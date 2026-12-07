<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GamesAndAppsController extends Controller
{
    /**
     * Display the privacy policy page for the Puzzle Game app.
     *
     * This method returns the privacy policy view for the Puzzle Game application.
     * It is used to show users the app's privacy information and data handling
     * details.
     *
     * @author   SGV
     * @version  1.0 - 20260522 - initial release
     * @return   \Illuminate\View\View Privacy policy view for the Puzzle Game app
     */
    public function viewToPuzzleGamePrivacyPolicy()
    {
        return view('games_apps.politica_privacidad_puzzle');
    }

      /**
     * Display the privacy policy page for the Puzzle Game app.
     *
     * This method returns the privacy policy view for the Puzzle Game application.
     * It is used to show users the app's privacy information and data handling
     * details.
     *
     * @author   SGV
     * @version  1.0 - 20260522 - initial release
     * @return   \Illuminate\View\View Privacy policy view for the Puzzle Game app
     */
    public function viewToQrMasterPrivacyPolicy()
    {
        return view('games_apps.politica_privacidad_qr_master');
    }


     public function viewToBibliaAndCadernoPrivacyPolicy()
    {
        return view('games_apps.politic_privacy_biblia_caderno');
    }

    
}
