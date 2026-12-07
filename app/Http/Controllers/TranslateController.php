<?php

namespace App\Http\Controllers;

use App\Helpers\Translations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
class TranslateController extends Controller
{
   /*
    * Change translate 
    * @author SGV
    * @version 1.0 - 20230215 - initial release
    * @param <String> locale - code iso of language selected
    * @return <void>
    **/
    public function changeLanguage($request){
        $language = Translations::normalizeLocale($request);

        if (in_array($language, Translations::supportedLocales(), true)) {
            Session::put('locale', $language);
        }

        return redirect()->back();
    }
}
