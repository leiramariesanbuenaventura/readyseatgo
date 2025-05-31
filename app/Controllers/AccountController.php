<?php

namespace App\Controllers;

use App\Libraries\EmailVerification;
use App\Models\StudentsModel;
use App\Models\AlumniModel;
use App\Models\VisitorsModel;
use CodeIgniter\API\ResponseTrait;

class AccountController extends BaseController
{
    use ResponseTrait;

    protected $db;
    protected $emailVerification;

    public function __construct()
    {
        helper(['form']);
        $this->db = \Config\Database::connect();
        $this->emailVerification = new EmailVerification();
    }

    public function index()
    {
        return view('fe_landing', ["PageTitle" => "Ready, Seat, Go"]);
    }

    public function login()
    {
        $details = ["PageTitle" => "Login"];

        if ($this->request->getMethod() == "POST") {
            $username = $this->request->getPost('username-input');
            $password = $this->request->getPost('password-input');

            $user = $this->db->table('login')
                ->groupStart()
                ->where('username', $username)
                ->orWhere('email', $username)
                ->groupEnd()
                ->get()
                ->getRowArray();

            if ($user && password_verify($password, $user['password'])) {
                // Regenerate session to prevent session fixation
                session()->regenerate();

                // Set session data
                session()->set([
                    'isLoggedIn' => true,
                    'username' => $user['username'],
                    'email' => $user['email'],
                    'user_id' => $user['id']
                ]);

                if ($user['username'] == "admin") {
                    return redirect()->to(base_url('AdminController/index'));
                } else {
                    return redirect()->to(base_url('DashboardController/index'));
                }
            } else {
                $details['error'] = 'Invalid username or password.';
            }
        }

        return view('fe_login', $details);
    }

    public function loginAPI()
    {
        $data = $this->request->getPost() ?: (array) $this->request->getJSON();

        $username = $data['username'] ?? null;
        $password = $data['password'] ?? null;

        if (!$username || !$password) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Username and password are required.'
            ]);
        }

        $userLoginData = $this->db->table('login')
            ->groupStart()
            ->where('username', $username)
            ->orWhere('email', $username)
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (!$userLoginData || !password_verify($password, $userLoginData['password'])) {
            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Invalid username or password.'
            ]);
        }

        // --- NEW/MODIFIED: Fetch full user profile based on username from login table ---
        $attendeeType = null;
        $userProfileData = null; // This will hold data from students, alumni, or visitor table

        // Determine attendee type from userLoginData
        $attendeeType = $userLoginData['attendee_type']; // Get attendee_type from login table [cite: 4]

        // Check students table
        $studentProfile = $this->db->table('students')
            ->where('username', $userLoginData['username'])
            ->get()
            ->getRowArray();

        if ($studentProfile) {
            // Merge login data with student-specific data
            $userProfileData = array_merge($userLoginData, $studentProfile);
            $attendeeType = 'UMak Student'; // Use the exact string as displayed in the app
        } else {
            // Check alumni table
            $alumniProfile = $this->db->table('alumni')
                ->where('username', $userLoginData['username'])
                ->get()
                ->getRowArray();

            if ($alumniProfile) {
                // Merge login data with alumni-specific data
                $userProfileData = array_merge($userLoginData, $alumniProfile);
                $attendeeType = 'Alumni'; // Use the exact string as displayed in the app
            } else {
                // Check visitor table
                $visitorProfile = $this->db->table('visitor')
                    ->where('username', $userLoginData['username'])
                    ->get()
                    ->getRowArray();

                if ($visitorProfile) {
                    // Merge login data with visitor-specific data
                    $userProfileData = array_merge($userLoginData, $visitorProfile);
                    $attendeeType = 'Visitor'; // Use the exact string as displayed in the app
                }
            }
        }

        if (!$userProfileData) {
            // Fallback if no specific profile found, but login was successful.
            // This might indicate a data inconsistency.
            // If userProfileData is still null, it means no entry in students, alumni, or visitor tables.
            // In this case, just use the login data.
            $userProfileData = $userLoginData;
        }

        // Prepare the response data, mapping database columns to API keys
        $responseUser = [
            'id' => $userLoginData['id'],
            'username' => $userLoginData['username'],
            'email' => $userLoginData['email'],
            'firstName' => $userLoginData['first_name'], // Get from login table [cite: 4]
            'surname' => $userLoginData['surname'],     // Get from login table [cite: 4]
            'birthdate' => $userLoginData['birthdate'], // Get from login table [cite: 4]
            'gender' => $userLoginData['gender'],       // Get from login table [cite: 4]
            'attendeeType' => $attendeeType, // Explicitly set based on which table was found
            'orgType' => null, // Default
            'contactPerson' => null // Default
        ];

        // Add conditional fields based on attendee type if they exist in userProfileData
        if ($attendeeType === 'UMak Student' || $attendeeType === 'Alumni') {
            $responseUser['orgType'] = $userProfileData['college_department'] ?? null;
        } elseif ($attendeeType === 'Visitor') {
            $responseUser['contactPerson'] = $userProfileData['contact_person'] ?? null;
        }
        // --- END NEW/MODIFIED ---

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Login successful',
            'user' => $responseUser // Return the complete user profile
        ]);
    }

    public function signup()
    {
        return view('fe_signup', ["PageTitle" => "Sign Up"]);
    }

    public function createAccount()
    {
        $attendeeType = $this->request->getPost('attendee_type');
        $username = $this->request->getPost('username');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $existingUser = $this->db->table('login')
            ->groupStart()
            ->where('username', $username)
            ->orWhere('email', $email)
            ->groupEnd()
            ->get()
            ->getRow();

        if ($existingUser) {
            if ($existingUser->username === $username) {
                return $this->response->setJSON(['success' => false, 'message' => 'Username already exists.']);
            }
            if ($existingUser->email === $email) {
                return $this->response->setJSON(['success' => false, 'message' => 'Email already exists.']);
            }
        }

        // Validate attendee type once
        if (!in_array($attendeeType, ['student', 'alumni', 'visitor'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'Invalid attendee type.']);
        }

        $commonData = [
            'attendee_type' => $attendeeType,
            'first_name' => $this->request->getPost('first_name'),
            'surname' => $this->request->getPost('surname'),
            'birthdate' => $this->request->getPost('birthdate'),
            'gender' => $this->request->getPost('gender'),
            'email' => $email,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_DEFAULT) // Hash password for login table
        ];

        // Insert into login table first
        $loginModel = $this->db->table('login');
        if (!$loginModel->insert($commonData)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Failed to create login account.']);
        }

        // Now insert into the specific profile table
        $profileData = [
            'username' => $username // Link using username
        ];

        if ($attendeeType === 'student') {
            $profileData['college_department'] = $this->request->getPost('college_department');
            $this->db->table('students')->insert($profileData);
        } elseif ($attendeeType === 'alumni') {
            $profileData['college_department'] = $this->request->getPost('college_department');
            $this->db->table('alumni')->insert($profileData);
        } else { // visitor
            $profileData['contact_person'] = $this->request->getPost('contact_person');
            $this->db->table('visitor')->insert($profileData);
        }

        return $this->response->setJSON(['success' => true, 'message' => 'Account created successfully.']);
    }

    // Handle sending verification code
    public function sendVerificationCode()
    {
        $input = json_decode($this->request->getBody(), true);

        $email = $input['email'] ?? null;
        $firstName = $input['firstName'] ?? null;
        $surname = $input['surname'] ?? null;

        if (!$email || !$firstName) {
            return $this->failValidationErrors('Email and first name are required.');
        }

        // Send email and get the code
        $code = $this->emailVerification->sendVerificationCode($email, $firstName . ' ' . $surname);

        if (!$code) {
            return $this->failServerError('Failed to send verification email.');
        }

        // Insert or update code in email_verifications table
        $builder = $this->db->table('email_verifications');

        // Check if record exists for this email
        $existing = $builder->where('email', $email)->get()->getRow();

        $data = [
            'email' => $email,
            'code' => $code,
            'created_at' => date('Y-m-d H:i:s'),
            'expires_at' => date('Y-m-d H:i:s', strtotime('+10 minutes')),
            'verified' => false
        ];


        if ($existing) {
            $builder->where('email', $email)->update($data);
        } else {
            $builder->insert($data);
        }

        return $this->respond([
            'success' => true,
            'message' => 'Verification code sent to ' . $email
        ]);
    }

    public function verifyEmailCode()
    {
        $input = json_decode($this->request->getBody(), true);

        $email = $input['email'] ?? null;
        $code = $input['code'] ?? null;

        if (!$email || !$code) {
            return $this->failValidationErrors('Email and code are required.');
        }

        $builder = $this->db->table('email_verifications');
        $record = $builder->where('email', $email)->where('code', $code)->get()->getRow();

        if (!$record) {
            return $this->fail('Invalid or expired verification code.');
        }

        $createdAt = strtotime($record->created_at);
        if (time() - $createdAt > 600) {
            return $this->fail('Verification code expired. Please request a new one.');
        }

        // Instead of deleting, mark as verified
        $builder->where('email', $email)->update(['verified' => true]);

        return $this->respond([
            'success' => true,
            'message' => 'Email verified successfully.'
        ]);
    }

    /**
     * API endpoint to fetch detailed user profile information based on username.
     */
    public function getUserProfileAPI()
    {
        $request = \Config\Services::request();
        $username = $request->getGet('username'); // Expect username as a GET parameter

        if (!$username) {
            return $this->failValidationErrors('Username is required.');
        }

        // 1. Fetch user from the 'login' table first using username or email
        $userLoginData = $this->db->table('login')
            ->groupStart()
            ->where('username', $username)
            ->orWhere('email', $username) // Allow fetching by email too, for flexibility
            ->groupEnd()
            ->get()
            ->getRowArray();

        if (!$userLoginData) {
            return $this->failNotFound('User not found.');
        }

        // 2. Determine attendee type to query the correct profile table
        $attendeeType = null;
        $userProfileData = null; // This will hold data from students, alumni, or visitor table

        // Check students table
        $studentProfile = $this->db->table('students')
            ->where('username', $userLoginData['username']) // Use username for lookup
            ->get()
            ->getRowArray();

        if ($studentProfile) {
            $attendeeType = 'UMak Student';
            $userProfileData = $studentProfile;
        } else {
            // Check alumni table
            $alumniProfile = $this->db->table('alumni')
                ->where('username', $userLoginData['username']) // Use username for lookup
                ->get()
                ->getRowArray();

            if ($alumniProfile) {
                $attendeeType = 'Alumni';
                $userProfileData = $alumniProfile;
            } else {
                // Check visitor table
                $visitorProfile = $this->db->table('visitor')
                    ->where('username', $userLoginData['username']) // Use username for lookup
                    ->get()
                    ->getRowArray();

                if ($visitorProfile) {
                    $attendeeType = 'Visitor';
                    $userProfileData = $visitorProfile;
                }
            }
        }

        // 3. Prepare the response data, mapping database columns to API keys
        $responseUser = [
            'id' => $userLoginData['id'], // Keep ID for potential future use
            'username' => $userLoginData['username'],
            'email' => $userLoginData['email'],
            // Map common profile fields directly from $userLoginData
            'firstName' => $userLoginData['first_name'], // Get from login table [cite: 4]
            'surname' => $userLoginData['surname'],     // Get from login table [cite: 4]
            'birthdate' => $userLoginData['birthdate'], // Get from login table [cite: 4]
            'gender' => $userLoginData['gender'],       // Get from login table [cite: 4]
            'attendeeType' => $attendeeType, // Explicitly set based on which table was found
            // Conditional fields based on attendee type
            'orgType' => null, // Default
            'contactPerson' => null // Default
        ];

        if ($attendeeType === 'UMak Student' || $attendeeType === 'Alumni') {
            $responseUser['orgType'] = $userProfileData['college_department'] ?? null;
        } elseif ($attendeeType === 'Visitor') {
            $responseUser['contactPerson'] = $userProfileData['contact_person'] ?? null;
        }

        return $this->respond([
            'status' => 'success',
            'message' => 'User profile fetched successfully.',
            'user' => $responseUser
        ]);
    }
}