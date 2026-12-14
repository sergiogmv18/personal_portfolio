<?php

namespace App\Http\Controllers;

use App\Models\Companies;
use App\Models\Skill;
use Illuminate\Http\Request;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

class PortofolioController extends Controller
{
    
    public function index()
    {
        $skill = new Skill();
        $companies = new Companies();
        $skills = $skill->getAllSkills();
        $clients = $companies->getAllClientsCompanies();
        $projects = $companies->getAllProjects();
        $data = [
            'skills' => $skills,
            'companies' => $clients,
            'projects' => $projects,
        ];
        // Logic to retrieve and display portfolio data
        // This could include fetching projects, skills, etc.
        return view('main', $data);
    }


    public function curriculumEditable()
    {
        return view('curriculum_editable');
    }



    

    /**
     * Process contact form submission: validate input and send notification email.
     *
     * @param  \Illuminate\Http\Request  $request
     * @author SGV
     * @version 1.0 - 20250616 - initial release
     * @return array|\Illuminate\Http\RedirectResponse
     */
    public function sendContact(Request $request)
    {
        try {
            $data = $request->validate([
                'fullName'  => 'required|string|max:255',
                'email'     => 'required|email|max:255',
                'comments'   => 'required|string',
            ], [
                'fullName.required' => translate('please enter your name.'),
                'fullName.max' => translate('Please enter no more than 255 characters.'),
                'email.required' => translate('please enter your email.'),
                'email.email' => translate('please enter a valid email.'),
                'email.max' => translate('Please enter no more than 255 characters.'),
                'comments.required' => translate('please write a message.'),
            ]);
        } catch (ValidationException $e) {
            if (!$request->ajax() && $request->prefers(['application/json', 'text/html']) === 'text/html') {
                return back()->withErrors($e->errors())->withInput();
            }

            return [
                'success' => false,
                'errors' => $e->errors(),
            ];
        }

        Mail::to([
            'sergiogmv18@gmail.com',
            'contact@inspixworks.com',
        ])->send(new ContactFormMail($data));

        $message = translate('sent successfully, we will be in touch soon');

        if ($request->wantsJson()) {
            return ['success' => true, 'message' => $message];
        }

        return back()->with('success', $message);
    }
 
}
