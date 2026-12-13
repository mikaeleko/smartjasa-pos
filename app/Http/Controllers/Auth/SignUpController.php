<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Repositories\ShopCategoryRepository;
use App\Repositories\EmailVerificationRepository;
use App\Repositories\GeneralSettingRepository;
use App\Repositories\ShopRepository;
use App\Http\Requests\ShopOwnerRequest;
use App\Repositories\CurrencyRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use App\Repositories\Repository;
use App\Repositories\ShopSubscriptionRepository;
use App\Models\Shop;

class SignUpController extends Controller
{
    public function signup()
    {
        $shopCategories = ShopCategoryRepository::getAll();
        return view('auth.registration', compact('shopCategories'));
    }

    public function signupRequest(ShopOwnerRequest $request)
    {
        if (!config('mail.mailers.smtp.username') || !config('mail.mailers.smtp.password')) {
            return back()->with('error', 'Now you can not do signup because admin have not configured signup yet');
        }
        $user = UserRepository::storeByRequest($request);
        $shop = ShopRepository::storeByRequest($request, $user);
        $currency = CurrencyRepository::defaultCurrency($shop, $user);
        
        GeneralSettingRepository::storeByRequest($request, $shop, $currency);
        $user->shopUser()->attach($shop->id);
        $user->assignRole('admin');
        EmailVerificationRepository::sendMailByUser($user);
        
        $this->statusChanage($shop, 'Active');
        
        $trialRequest = new \Illuminate\Http\Request();
        $trialRequest->merge([
        'subscription_id' => 1,
        ]);
        ShopSubscriptionRepository::ShopSubscriptionChanage($trialRequest, $shop);
        
        return to_route('signin.index')->with('success', 'Sign Up successfully done! Please check your email inbox or spam');
    }

    public function varification($token)
    {
        $varificationCode = EmailVerificationRepository::query()->where('token', $token)->first();
        if (!$varificationCode) {
            return to_route('signin.index')->with('error', 'This Email already varified!');
        }
        UserRepository::emailVarifyAt($varificationCode->user);
        $varificationCode->delete();
        return to_route('signin.index')->with('success', 'Email successfully varified! But wait for authorize confirmation');
    }
    
    public function statusChanage(Shop $shop, $status)
    {
        ShopRepository::statusChanageByRequest($shop, $status);
        return back()->with('success', 'Shop status successfully chanaged');
    }
}
