<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    public function updateProfileFields(Request $request)
    {
        foreach ($request->all() as $key => $value) {
            $category = Category::whereRaw("REPLACE(LOWER(name), ' ', '_') = ?", [$key])->first();
            if ($category) {
                UserProfileField::updateOrCreate(
                    ['user_id' => auth()->id(), 'field_id' => $category->id],
                    ['value' => is_array($value) ? json_encode($value) : $value]
                );
            }
        }

        return redirect()->back()->with('success', 'Profile fields updated successfully');
    }
    

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }

    
    public function updateBioAndAchievements(Request $request)
    {
        $request->validate([
            'bio' => 'required|string|max:1000',
            'achievements' => 'required|string|max:1000',
        ]);
    
        $user = Auth::user();
    
        $candidate = $user->candidate;
    
        if (!$candidate) {
            return response()->json(['isSuccess' => false, 'message' => 'Candidate not found.'], 404);
        }
    
        
        return response()->json(['isSuccess' => true, 'message' => 'Profile updated successfully.']);
    }

     

    public function profile(Request $request)
    {
        if (auth()->check()) {
            $currentUser = auth()->user();
            $user = User::findOrFail($currentUser->id);
            $socialLinks = $user->social_links ?? [];
    
            $profileParent = Category::where('name', 'users setting')->first();
    
            $profileTabs = collect();
            if ($profileParent) {
                $profileTabs = Category::where('parent_id', $profileParent->id)
                    ->where('status', 'Active')
                    ->orderBy('position', 'asc')
                    ->get();
    
                foreach ($profileTabs as $tab) {
                    $tab->subTabs = Category::where('parent_id', $tab->id)
                        ->where('status', 'Active')
                        ->orderBy('position', 'asc')
                        ->get();
    
                    foreach ($tab->subTabs as $subTab) {
                        // Load saved form settings
                        $form = FormBuilder::where('tab_id', $tab->id)
                            ->where('sub_tab_id', $subTab->id)
                            ->where('publish_status', 'yes')
                            ->with('fields')
                            ->first();
    
                        if ($form) {
                            // attach form-level settings
                            $subTab->form_settings = $form;
    
                            // load fields by saved order and settings
                            $fields = collect();
                            foreach ($form->fields as $savedField) {
                                $field = Category::with('children')
                                    ->where('id', $savedField->field_id)
                                    ->where('status', 'Active')
                                    ->first();
                                if ($field) {
                                    $field->column_width = $savedField->column_width;
                                    $field->order = $savedField->field_order;
                                    $fields->push($field);
                                }
                            }
                            $subTab->fields = $fields->sortBy('order')->values();

                        } else {
                            $subTab->form_settings = null;
                            $subTab->fields = Category::where('parent_id', $subTab->id)
                                ->where('status', 'Active')
                                ->orderBy('position', 'asc')
                                ->with('children')
                                ->get();
                        }
                    }
                }
            }
    
            return view('backend.user-profile', compact('user', 'socialLinks', 'profileTabs'));
        }
    
        abort(403, 'Unauthorized');
    }






}


