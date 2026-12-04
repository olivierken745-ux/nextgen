@extends("frontend.layout.master")
@section('title','Global NextGen Medical Sciences | My Account')
@section("content")   
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet" />
<!-- Home Start -->
<section id="home" class="home-main-block product-home">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <nav aria-label="breadcrumb" class="breadcrumb-main-block">
          <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{url('/')}}" title="Home">{{__('Home')}}</a></li>
            <li class="breadcrumb-item">{{__('Account')}}</li>
            <li class="breadcrumb-item active" aria-current="page">{{__('Manage Address')}}</li>
          </ol>
        </nav>
        <div class="about-breadcrumb-block wishlist-breadcrumb" style="background-image: url('<?= URL::to('/'); ?>/frontend/assets/images/wishlist/breadcrum.png');">
          <div class="breadcrumb-nav">
              <h3 class="breadcrumb-title">{{__('Manage Address')}}</h3>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Home End -->

<!-- My Account Start -->
<section id="my-account" class="my-account-main-block popular-item-main-block">
  <div class="container">
    <div class="row">
      <?php $active['active'] = 'Address'; ?>
      @include('frontend.profile.sidebar',$active)
      <div class="col-lg-9 col-md-8">
        <div class="tab-content" id="v-pills-tabContent">
          <div class="personal-info-block">
            <div class="row">
              <div class="col-lg-6">
                <h3 class="section-title">{{ __('Manage Address') }}</h3>
              </div>
              <div class="col-lg-6">
                <a href="javascript:" data-bs-toggle="modal" data-bs-target="#mngaddress" class="btn btn-info"><i data-feather="plus" width="18px" height="18px"></i> {{ __('Add New') }}</a>
                <!-- Add Modal -->
                <div class="modal fade" id="mngaddress" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <div class="modal-header">
                        <h5 class="p-2 modal-title" id="myModalLabel">{{ __('Add Address') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                      </div>
                      <div class="modal-body">
                        <form action="{{ route('address.store') }}" role="form" method="POST">
                          @csrf

                          @php
                            $ifadd = count(Auth::user()->addresses);
                          @endphp

                          <div class="row">
                            <div class="col-lg-4 col-md-6 col-12">
                              <div class="mb-3">
                                <label class="font-weight-bold" class="font-weight-normal">{{ __('Name') }}:</label>
                                <input required type="text" @if($ifadd<1) value="{{ Auth::user()->name }}" @else value="" @endif placeholder="{{ __('Enter name') }}" name="name" class="form-control">
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                              <div class="mb-3">
                                <label class="font-weight-bold" class="font-weight-normal">{{ __('Phone No') }}:</label>
                                <input pattern="[0-9]+" required type="text" @if($ifadd<1) value="{{ Auth::user()->mobile }}" @else value="" @endif name="phone" placeholder="{{ __('Enter phone no') }}" class="form-control">
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                              <div class="mb-3">
                                <label class="font-weight-bold" class="font-weight-normal">{{ __('Email') }}:</label>
                                <input required type="email" value="{{ Auth::user()->email }}" name="email" placeholder="{{ __('Enter email') }}" class="form-control">
                              </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-12">
                              <div class="mb-3">
                                <label class="font-weight-bold" class="font-weight-normal">{{ __('Address') }}: </label>
                                <textarea required name="address" id="address" cols="20" rows="5" class="form-control">{{ old('address') }}</textarea>
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                              <div class="mb-3">
                                <label class="font-weight-bold" class="font-weight-normal">{{ __('Country') }} <span class="required">*</span></label>
                                <select data-placeholder="{{ __("Please select country") }}" required name="country_id" class="form-control select2" id="country_id">
                                  <option value="">{{ __("Please Choose") }}</option>
                                  @foreach($country as $c)
                                    <option value="{{ $c->id }}">{{ $c->nicename ?? $c->name }}</option>
                                  @endforeach
                                </select>
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                              <div class="mb-3">
                                <label class="font-weight-bold" class="font-weight-normal">{{ __('State') }} <span class="required">*</span></label>
                                <select data-placeholder="Please select state" required name="state_id" class="form-control select2" id="upload_id">
                                  <option value="">{{ __("Please choose") }}</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                              <div class="mb-3">
                                <label class="font-weight-bold" class="font-weight-normal">{{ __('City') }} <span class="required">*</span></label>
                                <select data-placeholder="{{ __("Please select city") }}" required name="city_id" id="city_id" class="form-control select2">
                                  <option value="">{{ __("Please Choose") }}</option>
                                </select>
                              </div>
                            </div>
                            <div class="col-lg-4 col-md-6 col-12">
                              <div class="mb-3">
                                @if(!empty($pincodesystem) && $pincodesystem == 1)
                                <label class="font-weight-bold" class="font-weight-normal">{{ __('Zipcode') }}/
                                  {{ __('Pincode') }}: <span class="required">*</span> </label>
                                <input pattern="[0-9]+" value="{{ old('pin_code') }}" placeholder="{{ __('Enter pin code') }}" type="text"
                                  id="pincode" class="form-control z-index99" name="pin_code">
                                <br>
                                @else
                                <label class="font-weight-bold" class="font-weight-normal">{{ __('Zipcode') }}/
                                  {{ __('Pincode') }}:</label>
                                <input pattern="[0-9]+" value="{{ old('pin_code') }}" placeholder="{{ __('Enter pin code') }}" type="text"
                                  id="pincode" class="form-control z-index99" name="pin_code">
                                @endif
                              </div>
                            </div>
                           
                            <div class="col-lg-12 col-md-12 col-12">
                              <div class="mb-3">
                                <div class="form-group checkout-personal-dtl">
                                  <label class="address-checkbox">{{ __('Set Default Address') }}
                                    <input type="checkbox" name="setdef"> 
                                    <span class="checkmark"></span>
                                  </label>
                                </div>
                              </div>
                            </div>
                            <div class="col-lg-12 col-md-12 col-12">
                              <button class="btn btn-primary"><i data-feather="save"></i>{{ __('Submit') }}</button>
                            </div>
                          </div>
                        </form>
                      </div>

                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="row mt-4">
                @if(count($addresss)>0)
                  @foreach($addresss as $key => $address)
                    @php
                    $c  = optional(App\Allcountry::where('id',$address->country_id)->first())->nicename ?? '';
                    $s  = optional(App\Allstate::where('id',$address->state_id)->first())->name ?? '';
                    $ci = optional(App\Allcity::where('id',$address->city_id)->first())->name ?? '';
                    @endphp

                    <table class="table manage-address-block">
                      <tbody>
                        <tr>
                          <td style="width: 25%">
                            <div class="{{ $address->defaddress == 1 ? "activedef" : "user-header" }}">
                              <h6>{{$address->name}}, {{ $address->phone }}</h6>
                              @if($address->defaddress == 1)
                              <div class="ribbon ribbon-top-right"><span>{{ __('Default') }}</span></div>
                              @endif
                            </div>
                          </td>
                          <td style="width: 60%">
                            <p>{{ strip_tags($address->address) }}, {{ $ci }}, {{ $s }}, {{ $c }}@if (isset($address->pin_code)),({{ $address->pin_code }}) @endif</p>
                          </td>
                          <td style="width: 15%">
                            <div class="manage-add-btn">
                              <button title="{{ __('Edit Address') }}" data-bs-toggle="modal" data-bs-target="#editModal{{ $address->id }}" class="editlabel btn btn-sm btn-info">
                                <i data-feather="edit"></i>
                              </button>
                              <button title="{{ __('Delete Address') }}" type="button" @if(env('DEMO_LOCK')==0) data-bs-toggle="modal" data-bs-target="#deletemodal{{ $address->id }}" @else disabled="" title="This action is disabled in demo !" @endif class="delbtn btn btn-danger btn-sm"><i data-feather="trash"></i></button>
                            </div>
                          </td>
                        </tr>
                      </tbody>
                    </table>
                    
                    <!-- Edit Modal -->
                    <div class="modal fade" id="editModal{{ $address->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="p-2 modal-title" id="myModalLabel">{{ __('Edit Address') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          </div>
                          <div class="modal-body">
                            <form action="{{ route('address.update',$address->id) }}" role="form" method="POST">
                              @csrf
                              <div class="row">
                                <div class="col-lg-4 col-md-6 col-12">
                                  <div class="mb-3">
                                    <label class="font-weight-bold" class="font-weight-normal" for="name">{{ __('Name') }}:<span class="required">*</span></label>
                                    <input required="" name="name" type="text" value="{{ $address->name }}" placeholder="{{ __('Name') }}" class="form-control">
                                  </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-12">
                                  <div class="mb-3">
                                    <label class="font-weight-bold" class="font-weight-normal" for="email">{{ __('Email') }}: <span class="required">*</span></label>
                                    <input type="email" placeholder="Edit Email" class="form-control" name="{{ __('email') }}" value="{{ $address->email }}">
                                  </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-12">
                                  <div class="mb-3">
                                    <label class="font-weight-bold" class="font-weight-normal" for="email">{{ __('PhoneNo') }}: <span class="required">*</span></label>
                                    <input pattern="[0-9]+" type="text" placeholder="Edit Phone no" class="form-control" name="{{ __('phone') }}" value="{{ $address->phone }}">
                                  </div>
                                </div>
                                
                                <div class="col-lg-4 col-md-6 col-12">
                                  <div class="mb-3">
                                    <label class="font-weight-normal">{{ __('City') }} <span class="required">*</span></label>
                                    <select required="" name="city_id" id="city_id{{ $address->id }}" class="form-control">
                                      <option value="">{{ __('Please Choose City') }}</option>

                                      @foreach($city = App\Allcity::where('state_id',$address->state_id)->get() as $cit)
                                      <option value="{{$cit->id}}" {{ $cit->id == $address->city_id ? 'selected' : '' }}>
                                        {{ $cit->name }}
                                      </option>
                                      @endforeach
                                    </select>
                                  </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-12">
                                  <div class="mb-3">
                                    <label class="font-weight-bold" class="font-weight-normal">{{ __('State') }} <span class="required">*</span></label>
                                    <select required="" onchange="getcity('{{ $address->id }}')" name="state_id" class="form-control" id="upload_id{{ $address->id }}">
                                      @php
                                      $findcon = App\Allcountry::find($address->country_id);
                                      $editStates = $findcon ? $findcon->states : collect();
                                      @endphp

                                      <option value="">{{ __('Please Choose State') }}</option>
                                      @foreach($editStates as $state)
                                      <option value="{{$state->id}}" {{ $state->id == $address->state_id ? 'selected="selected"' : '' }}>{{$state->name}}</option>
                                      @endforeach
                                    </select>
                                  </div>
                                </div>
                                <div class="col-lg-4 col-md-6 col-12">
                                  <div class="mb-3">
                                    <label class="font-weight-bold" class="font-weight-normal">{{ __('Country') }}<span class="required">*</span></label>
                                    <select required="" onchange="getstate('{{ $address->id }}')" name="country_id" class="form-control select2" id="edit_country_id{{ $address->id }}">
                                      <option value="">{{ __('Please Choose Country') }}</option>
                                      @foreach($country as $c)
                                      <option value="{{ $c->id }}"
                                        {{ (int) $c->id === (int) $address->country_id ? 'selected="selected"' : '' }}>
                                        {{ $c->nicename ?? $c->name }}
                                      </option>
                                      @endforeach
                                    </select>
                                  </div>
                                </div>                        
                                <div class="col-lg-4 col-md-6 col-12">
                                  <div class="mb-3">
                                    @if (!empty($pincodesystem) && $pincodesystem == 1)
                                    <label class="font-weight-bold" class="font-weight-normal">{{ __('Pincode') }}: <span class="required">*</span> </label>
                                    <input pattern="[0-9]+" required value="{{ $address->pin_code }}" onkeyup="pincodetry('{{ $address->id }}')" type="text" id="pincode{{ $address->id }}" class="form-control z-index99" name="pin_code">
                                    @endif
                                  </div>
                                </div>
                                <div class="col-lg-12 col-md-12 col-12">
                                  <div class="mb-3">
                                    <label class="font-weight-bold" class="font-weight-normal">{{ __('Address') }}: <span class="required">*</span></label>
                                    <textarea required="" name="address" id="address" cols="20" rows="5" class="form-control">{{ strip_tags($address->address) }}</textarea>
                                  </div>
                                </div>
                              </div>
                              <div class="col-lg-12 col-md-6 col-12">
                                <div class="mb-3">
                                  <div class="form-group checkout-personal-dtl">
                                    <label class="address-checkbox">{{ __('Set Default Address') }}
                                      <input {{ $address->defaddress == 1 ? "checked" : "" }} type="checkbox" name="setdef"> 
                                      <span class="checkmark"></span>
                                    </label>
                                  </div>
                                </div>
                              </div>
                              <div class="col-lg-12 col-md-6 col-12">
                                <button class="btn btn-primary"><i data-feather="save"></i>{{ __('Update') }}</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </div>

                    <!-- Delete Modal -->
                    <div class="modal fade delete-modal" id="deletemodal{{ $address->id }}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                      <div class="modal-dialog">
                      <div class="modal-content">
                        <div class="modal-header">
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                          <div class="delete-icon"></div>
                        </div>
                        <div class="modal-body text-center">
                          <h5 class="modal-heading">{{ __('Are You Sure ?') }}</h5>
                          <p>{{ __('Do you really want to delete this address? This process cannot be undone') }}.</p>
                        </div>
                        <div class="modal-footer">
                          <form method="post" action="{{route('address.del',$address->id)}}" class="pull-right">
                            {{csrf_field()}}
                            {{method_field("DELETE")}}
                            <button type="reset" class="btn btn-primary translate-y-3" data-bs-dismiss="modal">
                              {{ __('No') }}
                            </button>
                            <button type="submit" class="btn btn-danger">
                              {{ __('Yes') }}
                            </button>
                          </form>
                        </div>
                      </div>
                      </div>
                    </div>
                  @endforeach
                  {{ $addresss->links() }}
                @else
                  <h2><a class="cursor" data-target="#mngaddress" data-toggle="modal">{{ __('No Address') }}</a></h2>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- My Account End -->

@endsection
@section("script")

    
    <script>
$('#country_id').on('change', function () {
  var up = $('#upload_id').empty();
  var up1 = $('#city_id').empty();
  var cat_id = $(this).val();

  if (cat_id) {
    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "GET",
      url: baseUrl + '/choose_state',
      data: {
        catId: cat_id
      },
      success: function (data) {
        $('#country_id').append('<option value="">Please Choose</option>');
        up.append('<option value="">Please Choose</option>');
        up1.append('<option value="">Please Choose</option>');
        $.each(data, function (id, title) {
          up.append($('<option>', {
            value: id,
            text: title
          }));
        });
      },
      error: function (XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  }
});



$('#upload_id').on('change', function () {


  var up = $('#city_id').empty();
  var cat_id = $(this).val();
  if (cat_id) {

    $.ajax({
      headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      },
      type: "GET",
      url: baseUrl + '/choose_city',
      data: {
        catId: cat_id
      },
      success: function (data) {

        up.append('<option value="0">Please Choose</option>');
        $.each(data, function (id, title) {
          up.append($('<option>', {
            value: id,
            text: title
          }));
        });
      },
      error: function (XMLHttpRequest, textStatus, errorThrown) {
        console.log(XMLHttpRequest);
      }
    });
  }
});
    </script>
    @endsection
