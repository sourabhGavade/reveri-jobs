<?php

namespace App\Http\Controllers\Auth;

use DB;
use ImgUploader;
use App\ProfileCv;
use App\ProfileSkill;
use App\ProfileEducation;
use App\Events\UserRegistered;
use Illuminate\Http\Request;
use App\Helpers\DataArrayHelper;
use App\Http\Controllers\Controller;

/**
 * Step 2 of candidate registration ("Please fill form"), then the
 * confirmation page shown while the account waits for admin approval.
 */
class RegisterProfileController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            // The form is filled once; afterwards approval decides where the candidate goes.
            $user = $request->user();
            return ($user->is_active || $user->industry_id) ? redirect()->route('home') : $next($request);
        })->except('pending');
    }

    public function create()
    {
        return view('auth.register_profile', [
            'degreeLevels' => DataArrayHelper::langDegreelevelsArray(),
            'industries' => DataArrayHelper::langIndustriesArray(),
            'functionalAreas' => DataArrayHelper::langFunctionalAreasArray(),
            'jobExperiences' => DataArrayHelper::langJobExperiencesArray(),
            'jobSkills' => DataArrayHelper::langJobSkillsArray(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'degree_level_id' => 'required|integer|exists:degree_levels,degree_level_id',
            'industry' => 'required|array|max:10',
            'industry.*' => 'integer|distinct|exists:industries,industry_id',
            'functional_area' => 'required|array|max:10',
            'functional_area.*' => 'integer|distinct|exists:functional_areas,functional_area_id',
            'job_experience_id' => 'required|integer|exists:job_experiences,job_experience_id',
            'skills' => 'required|array|max:20',
            'skills.*' => 'integer|distinct|exists:job_skills,job_skill_id',
            'expected_salary' => 'required|integer|min:0|max:100000000',
            'cv_file' => 'required|file|mimes:pdf,doc,docx|max:5120',
        ]);

        $user = $request->user();
        $cvFile = ImgUploader::UploadDoc('cvs', $request->file('cv_file'), $user->name);

        DB::transaction(function () use ($user, $data, $cvFile) {
            // Stored comma-separated, as the existing profile form does (users.industry_id is varchar).
            $user->industry_id = implode(',', $data['industry']);
            $user->functional_area_id = implode(',', $data['functional_area']);
            $user->job_experience_id = $data['job_experience_id'];
            $user->expected_salary = $data['expected_salary'];
            $user->salary_currency = 'INR';
            $user->save();

            ProfileEducation::create(['user_id' => $user->id, 'degree_level_id' => $data['degree_level_id']]);
            ProfileCv::create(['user_id' => $user->id, 'title' => 'CV', 'cv_file' => $cvFile, 'is_default' => 1]);
            foreach ($data['skills'] as $skillId) {
                ProfileSkill::create(['user_id' => $user->id, 'job_skill_id' => $skillId, 'job_experience_id' => $data['job_experience_id']]);
            }
        });

        event(new UserRegistered($user)); // tells the admin there is a candidate to approve
        return redirect()->route('register.pending')->with('ga_events', [['candidate_registration_complete', []]]);
    }

    public function pending(Request $request)
    {
        return $request->user()->is_active ? redirect()->route('home') : view('auth.register_pending');
    }
}
