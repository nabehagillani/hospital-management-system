<?php
class AuthController extends Controller
{
    /** Role-picker landing page — the new front door of the app. */
    public function home()
    {
        if (Auth::check()) {
            $this->redirect(Auth::homeFor(Auth::role()));
        }
        $this->view('auth.home', [], null);
    }

    public function login()
    {
        if (Auth::check()) {
            $this->redirect(Auth::homeFor(Auth::role()));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();
            $email = trim($this->input('email'));
            $password = $this->input('password');
            $expectedRole = $this->input('expected_role');

            if (Auth::attempt($email, $password)) {
                if ($expectedRole && Auth::role() !== $expectedRole) {
                    $actualRole = Auth::role();
                    unset($_SESSION['user']); // clear the session without destroying it, so the flash message below survives
                    $this->flash('error', "Those credentials belong to a " . ucfirst($actualRole) . " account — please use the " . ucfirst($actualRole) . " portal instead.");
                    $this->redirect('home');
                }

                ActivityLog::record('Logged in');
                $this->redirect(Auth::homeFor(Auth::role()));
            }
            $this->flash('error', 'Invalid email or password.');
            $this->redirect('home');
        }

        // Direct GET visits to /login now just show the role-picker landing page.
        $this->redirect('home');
    }

    public function registerPatient()
    {
        if (Auth::check()) {
            $this->redirect(Auth::homeFor(Auth::role()));
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verify_csrf();

            $userModel = new User();
            $patientModel = new Patient();

            $name  = trim($this->input('name'));
            $email = trim($this->input('email'));
            $phone = trim($this->input('phone'));
            $password = $this->input('password');
            $gender = $this->input('gender', 'male');
            $dob = $this->input('dob') ?: null;

            if (!$name || !$email || !$password) {
                $this->flash('error', 'Please fill in all required fields.');
                $this->redirect('registerPatient');
            }

            if ($userModel->emailExists($email)) {
                $this->flash('error', 'An account with this email already exists.');
                $this->redirect('registerPatient');
            }

            $userId = $userModel->createWithHashedPassword([
                'name' => $name, 'email' => $email, 'password' => $password,
                'role' => 'patient', 'phone' => $phone,
            ]);

            $patientModel->create([
                'user_id' => $userId, 'name' => $name, 'gender' => $gender,
                'dob' => $dob, 'phone' => $phone, 'email' => $email,
            ]);

            $this->flash('success', 'Account created successfully! Please log in.');
            $this->redirect('home');
        }

        $this->view('auth.register', [], null);
    }

    public function logout()
    {
        ActivityLog::record('Logged out');
        Auth::logout();
        $this->redirect('home');
    }
}
