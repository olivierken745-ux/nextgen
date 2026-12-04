<?php

namespace App\Http\Controllers;

use App\TermsSettings;
use Illuminate\Http\Request;

class TermsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:terms-settings.update']);
        $this->ensureDefaultTerms();
        $this->setting = TermsSettings::all();
    }

    /**
     * Live often missing seller/user term rows → blade crashes on ->key
     */
    protected function ensureDefaultTerms()
    {
        $defaults = [
            'user-register-term' => [
                'title' => 'Terms and Conditions',
                'description' => '<p>By creating an account you agree to our terms of use and privacy policy.</p>',
            ],
            'seller-register-term' => [
                'title' => 'Seller Terms and Conditions',
                'description' => '<p>By applying as a seller you agree to our seller terms and marketplace policies.</p>',
            ],
        ];

        foreach ($defaults as $key => $data) {
            TermsSettings::firstOrCreate(
                ['key' => $key],
                [
                    'title' => $data['title'],
                    'description' => $data['description'],
                ]
            );
        }
    }

    public function userterms()
    {
        $this->setting = TermsSettings::all();
        $userTerm = $this->setting->firstWhere('key', 'user-register-term');
        $sellerTerm = $this->setting->firstWhere('key', 'seller-register-term');

        return view('admin.terms.term', compact('userTerm', 'sellerTerm'));
    }

    public function postuserterms(Request $request,$key){
        
        $term = $this->setting->firstWhere('key',$key);

        if($term){

            $request->validate([
                'title' => 'required',
                'description' => 'required'
            ]);

            $term->title = $request->title;
            $term->description = clean($request->description);

            $term->save();

            session()->flash('added',__('Terms has been updated !'));

            return back();


        }else{
            session()->flash('warning',__('404 | Not found !'));
            return redirect(route('admin.main'));
        }
    }
}
