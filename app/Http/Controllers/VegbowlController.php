<?php

namespace App\Http\Controllers;
use App\Models\Newsletter;
use Illuminate\Http\Request;

class VegbowlController extends Controller
{
    public function getHome()
    {
        return view('Vegbowl.homepage');
    }

     public function getAbout()
     {
        return view('Vegbowl.aboutpage');
     }

      public function getCatering()
     {
        return view('Vegbowl.cateringpage');
     }

     
      public function getContact()
     {
        return view('Vegbowl.contactuspage');
     }

       public function getLogin()
     {
        return view('Vegbowl.login');
     }

       public function getSignup()
     {
        return view('Vegbowl.signup');
     }

        public function getMeals()
     {
        return view('Vegbowl.meals');
     }

   //       public function getMenu()
   //   {
   //      return view('Vegbowl.menu');
   //   }
     
     
         public function getPopup()
     {
        return view('Vegbowl.popup');
     }
     
          public function getCart()
     {
        return view('Vegbowl.shopping');
     }




}
