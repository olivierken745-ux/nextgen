@extends('admin.layouts.master-soyuz')
@section('title',__("Create New Store |"))
@section('body')

<?php
  $data['heading'] = 'Create New Store';
  $data['title0'] = 'Stores & Products';
  $data['title1'] = 'All Stores';
  $data['title2'] = 'Create New Store';
?>
@include('admin.layouts.topbar',$data)

<div class="contentbar bardashboard-card">
  <div class="row">
   
    <div class="col-lg-12">
      @if ($errors->any())
      <div class="alert alert-danger" role="alert">
        @foreach($errors->all() as $error)
        <p>{{ $error}}<button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span></button></p>
        @endforeach
      </div>
      @endif
      <div class="card m-b-30">
        <div class="card-header">
          
          <div class="row">
            <div class="col-lg-8">
              <h5 class="box-title">{{__("Create New Store")}}</h5>
            </div>
            <div class="col-md-4">
              <div class="widgetbar">
                <a href=" {{url('admin/stores')}} " class="btn btn-primary-rgba"><i class="feather icon-arrow-left mr-2"></i>{{ __("Back")}}</a>
              </div>
            </div>
          </div>

        </div>
        <div class="card-body">
          <form action="{{route('stores.store')}}" class="form" method="POST" novalidate enctype="multipart/form-data">
              @csrf
              <div class="row">
                    <div class="col-md-4">
                          <div class="form-group">
                              <label class="text-dark">{{ __('Store Owner') }} : <span class="text-danger">*</span></label>
                                <select class="select2 form-control" name="user_id" required>
                                  <option value="">{{ __("Please Choose Store Owner") }}</option>
                                  @foreach($users as $user)
                                    <optgroup label="{{ $user->email }}">
                                    <option {{ old('user_id') == $user->id ? 'selected' : ""}} value="{{$user->id}}"> {{$user->name}}</option>
                                    </optgroup>
                                  @endforeach
                                </select>
                                <small>
                                <i class="fa fa-question-circle"></i> {{ __('Choose Store Owner') }}
                                </small>
                          </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="text-dark">{{ __('Store Name :') }} <span class="text-danger">*</span></label>
                            <input type="text" value="{{ old('name') }}" autofocus="" class="form-control @error('name') is-invalid @enderror" placeholder="{{ __('Enter Store Name') }}" name="name" required="">
                            <small class="text-muted">
                              <i class="fa fa-question-circle"></i> {{ __('Enter Store Name') }}
                            </small>
                        </div>
                    </div>
                    
                    <!-- email -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="text-dark">{{ __('Business Email :') }} <span class="text-danger">*</span></label>
                            <input type="text" value="{{ old('email') }}" autofocus="" class="form-control @error('email') is-invalid @enderror" placeholder="{{ __('Please enter business email') }}" name="email" required="">
                            <small>
                              <i class="fa fa-question-circle"></i> {{ __('Please enter business email') }}
                            </small>
                        </div>
                    </div>
                    
                    <!-- VAT/GSTIN No: -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="text-dark">{{ __('VAT/GSTIN No :') }} </label>
                            <input type="text" value="{{ old('vat_no') }}" autofocus="" class="form-control @error('vat_no') is-invalid @enderror" placeholder="{{ __('Please enter your GSTIN/VAT No.') }}" name="vat_no">
                            <small>
                              <i class="fa fa-question-circle"></i> {{ __('Please enter valid GSTIN/VAT No.') }}
                            </small>
                        </div>
                    </div>
                    
                    <!-- Phone -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="text-dark">{{ __('Phone :') }} </label>
                            <input pattern="[\+0-9\s\-]+" title="Invalid phone no." placeholder="Please enter phone no." type="text" id="first-name" name="phone" value="{{ old('phone') }}" class="form-control">
                            <small class="text-muted">
                              <i class="fa fa-question-circle"></i> {{ __('Please enter phone no.') }}
                            </small>
                        </div>
                    </div>
                    
                    <!-- Mobile -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="text-dark">{{ __('Mobile :') }} <span class="text-danger">*</span></label>
                            <input pattern="[\+0-9\s\-]+" title="Invalid mobile no." placeholder="e.g. +971 55 188 6195" type="text" id="first-name" name="mobile" class="form-control" value="{{ old('mobile') }}" required>
                            <small class="text-muted">
                              <i class="fa fa-question-circle"></i> {{ __('Please select Mobile no.') }}
                            </small>
                        </div>
                    </div>
                    
                    <!-- Store Address -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="text-dark">{{ __('Store Address :') }} <span class="text-danger">*</span></label>
                            <textarea class="form-control" required name="address" id="address" cols="30" rows="2">
                            {{ old('address') }}
                            </textarea>
                            <small class="text-muted">
                              <i class="fa fa-question-circle"></i> {{ __('Please Enter Store Address') }}
                            </small>
                        </div>
                    </div>
                    
                    <!-- Country -->
                    <div class="col-md-4">
                      <div class="form-group">
                          <label class="text-dark">{{ __('Country') }} : <span class="text-danger">*</span></label>
                          <select data-placeholder="{{ __('Country') }}" name="country_id" id="store_country_id" class="form-control select2 col-md-7 col-xs-12">
                            <option value="">{{ __("Please Choose") }}</option>
                            @foreach($countrys as $country)
                            @php
                              $country_name = DB::table('allcountry')->where('iso3', $country->country)->first();
                            @endphp
                            @if($country_name)
                            <option {{ (int) old('country_id') === (int) $country_name->id ? 'selected' : '' }} value="{{ $country_name->id }}">{{ $country_name->nicename }}</option>
                            @endif
                            @endforeach
                          </select>
                          <small>
                            <i class="fa fa-question-circle"></i> {{ __('Please select country') }}
                          </small>
                      </div>
                    </div>
                    
                    <!-- state -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="text-dark">{{ __('State') }} : <span class="text-danger">*</span></label>
                            <select data-placeholder="{{ __('Please select state') }}" required name="state_id" id="store_state_id" class="select2 form-control">
                              <option value="">{{ __("Please Choose") }}</option>
                            </select>
                            <small class="text-muted">
                              <i class="fa fa-question-circle"></i> {{ __('Please select state') }}
                            </small>
                        </div>
                    </div>
                    
                    <!-- city -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="text-dark">{{ __('City') }} : <span class="text-danger">*</span></label>
                            <select data-placeholder="{{ __('Please select city') }}" required name="city_id" id="store_city_id" class="select2 form-control">
                              <option value="">{{ __("Please Choose") }}</option>
                            </select>
                            <small class="text-muted">
                              <i class="fa fa-question-circle"></i> {{ __('Please select city') }}
                            </small>
                        </div>
                    </div>
                    
                    <!-- pincode -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="text-dark">{{ __('admin.pincode') }} :</label>
                            <input pattern="[0-9]+" title="{{ __("Invalid pincode/zipcode") }}" placeholder="{{ __('Please enter pincode') }}" type="text" id="first-name" name="pin_code" class="form-control" value="{{ old('pin_code') }}">
                            <small class="text-muted">
                              <i class="fa fa-question-circle"></i> {{ __('Please enter pincode') }}
                            </small>
                        </div>
                    </div>
                    
                    <!-- choosePayout -->
                    <div class="col-md-4">
                        <div class="form-group">
                            <label class="text-dark">{{ __('Please select preferred payout:') }} :</label>
                            <select class="select2 form-control" name="preferd" id="preferd" required>
                              <option value="">{{ __('admin.preferPayout') }}</option>
                              <option {{ old('preferd') == 'paypal' ? 'selected' : "" }} value="paypal">{{ __('Paypal') }}</option>
                              <option {{ old('preferd') == 'paytm' ? 'selected' : "" }} value="paytm">{{ __('Paytm') }}</option>
                              <option {{ old('preferd') == 'bank' ? 'selected' : "" }} value="bank">{{ __('Bank Transfer') }}</option>
                            </select>
                            <small class="text-muted">
                              <i class="fa fa-question-circle"></i> {{ __('Please select preferred payout') }}
                            </small>
                        </div>
                    </div>
                    
                    <!-- paypalemail -->
                    <div class="col-md-4">
                      <div class="form-group">
                          <label class="text-dark">{{__('Paypal email')}} :</label>
                            <input value="{{ old('paypal_email') }}" type="text" class="form-control" class="form-control" name="paypal_email" placeholder="eg:seller@paypal.com">
                            <small class="text-muted">
                              <i class="fa fa-question-circle"></i> {{ __('Please enter paypal email') }}
                            </small>
                      </div>
                    </div>
                    
                    <!-- AccountName -->
                    <div class="col-md-4">
                      <div class="form-group">
                          <label class="text-dark">{{ __('Account Name') }} :</label>
                          <input class="form-control" type="text" name="account_name" value="{{ old('account_name') }}"
                          placeholder="{{ __('Please Enter Account Name') }}"> <span
                          class="required">{{$errors->first('bank_name')}}</span>
                      </div>
                    </div>
                    
                    <!-- AccountNumber -->
                    <div class="col-md-4">
                      <div class="form-group">
                        <label class="text-dark">{{ __('Account Number') }}</label>
                        <input class="form-control" pattern="[0-9]+" title="{{ __('Invalid account no.') }}" type="text"  name="account"
                          value="{{ old('account') }}" placeholder="{{ __('Please Enter Account Number') }}"> <span
                          class="required">{{$errors->first('account')}}</span>
                      </div>
                    </div>
                    
                    <!-- BankName -->
                    <div class="col-md-4">
                      <div class="form-group">
                        <label class="text-dark"> {{ __('BankName') }} :</label>
                        <input class="form-control"  type="text" name="bank_name" value="{{ old('bank_name') }}"
                          placeholder="{{ __('Please Enter Bank Name') }}"> <span
                          class="required">{{$errors->first('bank_name')}}</span>
                      </div>
                    </div>
                    
                    <!-- IFSC Code -->
                    <div class="col-md-4">
                      <div class="form-group">
                        <label class="text-dark"> {{ __('IFSC Code') }} :</label>
                        <input class="form-control"  type="text" name="ifsc" value="{{ old('ifsc') }}"
                          placeholder="{{ __('Please Enter IFSC Code') }}"> <span
                          class="required">{{$errors->first('ifsc')}}</span>
                      </div>
                    </div>
                    
                    <!-- BranchAddress -->
                    <div class="col-md-4">
                      <div class="form-group">
                        <label class="text-dark">{{ __('Branch Address') }} : </label>
                        <input class="form-control"  type="text" id="first-name" name="branch" placeholder="{{ __("Please Enter Branch Address") }}"
                          value="{{ old('branch') }}">
                        <span class="required">{{$errors->first('branch')}}</span>
                      </div>
                    </div>
                    
                    <!-- paypalemail -->
                    <div class="col-md-6">
                        <div class="form-group">
                          <label class="text-dark"> {{__("Paytm Mobile No")}} : ({{ __('Applicable in India') }})</label>
                          <input value="{{ old('paytem_mobile') }}" type="text" class="form-control" class="form-control" name="paytem_mobile" placeholder="eg:7894561230">
                          <small class="text-muted">
                            <i class="fa fa-question-circle"></i> {{ __('Please enter Paytm Mobile No') }}
                          </small>
                        </div>
                    </div>
                    
                    <!-- Logo -->
                    <div class="col-md-6">
                      <div class="form-group">
                        <label class="text-dark">{{ __('Logo') }} :</label>
                        
                        <div class="input-group">
                          <div class="custom-file">
                            <input type="file" id="img_upload_input" name="store_logo" class="custom-file-input" id="inputGroupFile01" aria-describedby="inputGroupFileAddon01" onchange="readURL(this);" required/>
                            <label class="custom-file-label" for="inputGroupFile01">{{ __("Choose Logo") }} </label>
                          </div>
                        </div> <br>
                        <div class="thumbnail-img-block mb-3">
                          <img id="image-pre" class="img-fluid" alt="">
                        </div>  

                      </div>
                    </div>
                    
                    <!-- Status -->
                    <div class="col-md-4">
                      <div class="form-group">
                        <label class="text-dark">{{ __('Status') }} </label><br>
                        <label class="switch">
                          <input class="slider" type="checkbox" name="status" checked />
                          <span class="knob"></span>
                        </label>
                        <br>
                        <small>{{ __('(Toggle the store status.)') }}</small>
                      </div>
                    </div>
                    
                    <!-- Verified Store -->
                    <div class="col-md-4">
                      <div class="form-group">
                        <label class="text-dark">{{ __('Verified Store :') }}</label><br>
                        <label class="switch">
                          <input {{ old('verified_store') ? "checked" : "" }} type="checkbox" name="verified_store">
                          <span class="knob"></span>
                        </label>
                        <br>
                        <small>{{ __('(On The Product detail page if store is verified than it will add') }} <i class="fa fa-check-circle text-green"></i> {{ __('Symbol next to the store name.)') }}</small>
                      </div>
                    </div>
                                  
                    <!-- create and close button -->
                    <div class="col-md-12">
                        <div class="form-group">
                            <button type="reset" class="btn btn-danger mr-1"><i class="fa fa-ban"></i> {{ __("Reset")}}</button>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-check-circle"></i>
                            {{ __("Create")}}</button>
                        </div>
                    </div>
              </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
                        

@endsection

@section('custom-script')
<script>
  var baseUrl = @json(url('/'));
</script>
<script>
(function () {
  var $country = $('#store_country_id');
  var $state = $('#store_state_id');
  var $city = $('#store_city_id');

  function resetSelect2($el, placeholder) {
    if ($el.hasClass('select2-hidden-accessible')) {
      $el.select2('destroy');
    }
    $el.empty().append($('<option>', { value: '', text: placeholder || 'Please Choose' }));
    $el.select2({ width: '100%', placeholder: placeholder || 'Please Choose', allowClear: true });
  }

  function fillSelect2($el, data, placeholder) {
    if ($el.hasClass('select2-hidden-accessible')) {
      $el.select2('destroy');
    }
    $el.empty().append($('<option>', { value: '', text: placeholder || 'Please Choose' }));
    $.each(data || {}, function (id, title) {
      $el.append($('<option>', { value: id, text: title }));
    });
    $el.select2({ width: '100%', placeholder: placeholder || 'Please Choose', allowClear: true });
  }

  $country.off('change.storeGeo').on('change.storeGeo', function () {
    var catId = String($(this).val() || '').trim();
    resetSelect2($state, 'Please Choose');
    resetSelect2($city, 'Please Choose');
    if (!catId) return;

    $.ajax({
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      type: 'GET',
      url: (typeof baseUrl !== 'undefined' ? baseUrl : '') + '/admin/choose_state',
      data: { catId: catId },
      success: function (data) {
        fillSelect2($state, data, 'Please Choose');
        resetSelect2($city, 'Please Choose');
      }
    });
  });

  $state.off('change.storeGeo').on('change.storeGeo', function () {
    var catId = String($(this).val() || '').trim();
    resetSelect2($city, 'Please Choose');
    if (!catId) return;

    $.ajax({
      headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
      type: 'GET',
      url: (typeof baseUrl !== 'undefined' ? baseUrl : '') + '/admin/choose_city',
      data: { catId: catId },
      success: function (data) {
        fillSelect2($city, data, 'Please Choose');
      }
    });
  });
})();
</script>
<script>
    $('.thumbnail-img-block').hide();
    function readURL(input) {

      if (input.files && input.files[0]) {
        var reader = new FileReader();

        reader.onload = function (e) {
          $('.thumbnail-img-block').show();
          $('#image-pre').attr('src', e.target.result);
        }
        
        reader.readAsDataURL(input.files[0]);
      }
    }
  </script>
@endsection