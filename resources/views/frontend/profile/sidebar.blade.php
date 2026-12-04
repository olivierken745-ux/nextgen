@php
    $user = $user ?? auth()->user();
    $active = $active ?? '';
    $aff_system = $aff_system ?? \App\Affilate::first();
    $genrals_settings = $genrals_settings ?? \App\Genral::first();
    $wallet_system = $wallet_system ?? optional($genrals_settings)->wallet_enable;
    $vendor_system = $vendor_system ?? optional($genrals_settings)->vendor_enable;
    $sellerac = ($user && isset($user->id))
        ? \App\Store::where('user_id', '=', $user->id)->first()
        : null;
@endphp
<div class="col-lg-3 col-md-4">
    <div class="nav flex-column nav-pills me-3" id="v-pills-tab" role="tablist" aria-orientation="vertical">
        <a class="nav-link {{$active=='Info'?'active':''}}" href="{{url('profile')}}"><i data-feather="user"></i>{{__('Personal Info')}}</a>
        <a class="nav-link {{$active=='Address'?'active':''}}" href="{{url('manageaddress')}}"><i data-feather="columns"></i>{{ __('Manage Address') }}</a>
        <a class="nav-link {{$active=='2Fa'?'active':''}}" href="{{url('2fa')}}"><i data-feather="unlock"></i>{{__('2FA Auth')}}</a>
        @if($aff_system && $aff_system->enable_affilate == 1)
        <a class="nav-link {{$active=='Affilate'?'active':''}}" href="{{url('user/affiliate/settings')}}"><i data-feather="users"></i>{{ __('Affiliate Dashboard') }}</a>
        @endif
        <a class="nav-link {{$active=='Myorder'?'active':''}}" href="{{url('order')}}"><i data-feather="crosshair"></i>{{ __('My Orders') }}</a>
        <a class="nav-link {{$active=='Mychat'?'active':''}}" href="{{url('mychats')}}"><i data-feather="message-circle"></i>{{ __('My Chats') }}</a>
        @if($wallet_system == 1)
        <a class="nav-link {{$active=='Wallet'?'active':''}}" href="{{ route('user.wallet.show') }}"><i data-feather="credit-card"></i> {{ __('My Wallet') }}</a>
        @endif
        <a class="nav-link {{$active=='Failedt'?'active':''}}" href="{{url('myfailedtranscations')}}"><i data-feather="list"></i>{{ __('My Failed Transactions') }}</a>
        <a class="nav-link {{$active=='Ticket'?'active':''}}" href="{{url('mytickets')}}"><i data-feather="file"></i>{{ __('My Tickets') }}</a>
        <a class="nav-link {{$active=='Mybankac'?'active':''}}" href="{{url('mybank')}}"><i data-feather="credit-card"></i>{{ __('My Bank Accounts') }}</a>
        @if($vendor_system == 1 && auth()->check() && auth()->user()->role_id != "a")
            @if(empty($sellerac))
                <a class="nav-link" href="{{ route('applyforseller') }}">
                    <i data-feather="check-circle"></i>{{ __('Apply for Seller Account') }}
                </a>
            @else
                <a class="nav-link" href="{{ route('seller.dboard') }}">
                    <i data-feather="aperture"></i>{{ __('Seller Dashboard') }}
                </a>
            @endif
        @endif

        <a class="nav-link {{$active=='ChangePassword'?'active':''}}" href="{{url('change/password')}}"><i data-feather="key"></i>{{ __('Change Password') }}</a>

    </div>
</div>
