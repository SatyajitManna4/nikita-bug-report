<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;
use App\Models\BugModel;
use Google\Client as GoogleClient;
use Google\Service\Oauth2 as GoogleOauth2;


class HomeController extends BaseController
{
    public function index()
    {
        return view('BugReporter/index');
    }

    public function signUpForm(){
          $this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
          $this->response->setHeader('Pragma', 'no-cache');
          $this->response->setHeader('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');
          return view('BugReporter/signUpForm');
    }
    
    public function signUp(){
        $UserModel=new UserModel();
        $rules=[
            'username' =>'required|min_length[3]',
            'email' =>'required|is_unique[users.email]',
            'password' =>'required|min_length[4]', 
            'role'     => 'required|in_list[REPORTER,DEVELOPER,LEAD]',
                    
        ];
            $messages = [
            'email' => [
            'is_unique' => 'User already exists',
            ],
          ];

        if(!$this->validate($rules,$messages)){
            return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
        }
        $data=[
            'username' => $this->request->getPost('username'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),//60-character string,
            'role'     => $this->request->getPost('role'),
        ];
        $UserModel->save($data);
        return redirect()->to(base_url('loginForm'))->with('status',"Registration Successful . please log in ");
    }

    public function googlelogin(){
        $client=new GoogleClient();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
       $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
       $client->addScope('email');
       $client->addScope('profile');
    return redirect()->to($client->createAuthUrl());
    // generates Google's official login URL
    }

    public function googleCallback(){
         $UserModel=new UserModel();
    $code = $this->request->getGet('code');
    if (!$code) {
        return redirect()->to(base_url('loginForm'))->with('error', 'Google login failed.');
    }
    $client = new GoogleClient();
    $client->setClientId(env('GOOGLE_CLIENT_ID'));
    $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
    $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));

    $token = $client->fetchAccessTokenWithAuthCode($code);
    if (isset($token['error'])) {
        return redirect()->to(base_url('loginForm'))->with('error', 'Authentication failed.');
    }

    $client->setAccessToken($token['access_token']);
    $googleUser = (new GoogleOauth2($client))->userinfo->get();
    $user = ($UserModel)->where('email', $googleUser->email)->first();

      if (!$user) {
        session()->set('temp_google_user', [
            'username' => $googleUser->name,
            'email'    => $googleUser->email,
        ]);
        return redirect()->to(base_url('select-role'));
    }


    session()->set([
        'user_id'    => $user['user_id'],
        'username'   => $user['username'],
        'email'      => $user['email'],
        'role'       => $user['role'],
        'isLoggedIn' => true,
    ]);

    return redirect()->to(base_url(strtolower($user['role']) . 'dashboard'));
}


     public function loginForm()
    {
        return view('BugReporter/login');
    }

      public function login()
    {
          $this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
          $this->response->setHeader('Pragma', 'no-cache');
          $this->response->setHeader('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');


        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

         $UserModel=new UserModel();//db
        $user=$UserModel->where('email',$email) //WHERE email = '...' 
                    ->first(); //first matching row
        // for login error
         if(!$user|| !password_verify($password,$user['password'])){
            return redirect()->back()->with('error','Invalid Email,or, Password');
         }     

        session()->set([
            'user_id'=>$user['user_id'],
            'email'=>$user['email'],
            'role'=>$user['role'],
            'username'=>$user['username'],
            'isLoggedIn'=>true,
        ]);
        return redirect()->to('/' . strtolower($user['role']) . 'dashboard')->with('status','Login successful! Welcome back');
    }

    public function reporterdashboard(){
        if(session('role')!='REPORTER'){
            return redirect()->to(base_url('loginForm'));
        }
        $this->response->setHeader('cache-control','no-store');
        $this->response->setHeader('Pragma', 'no-cache');
        $this->response->setHeader('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');

        $BugModel=new BugModel();
        $data['bugs']=$BugModel->where('reporter_id',session('user_id'))->findAll();
        return view('BugReporter/reporterdashboard',$data);
    }
    public function logout(){
        session()->destroy();
        return redirect()->to(base_url('loginForm'));
    }

     public function reportForm(){
         $this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
          $this->response->setHeader('Pragma', 'no-cache');
          $this->response->setHeader('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');
     
        return view('BugReporter/reportForm');
    }
    public function submitReporterData(){
        $BugModel=new BugModel();

        $rules = [
         'bugs_title'        => 'required|min_length[3]|max_length[100]',
         'step_to_reproduce' => 'required|min_length[5]|max_length[300]',
         'description'       => 'required|min_length[10]|max_length[1000]',
        'severity'          => 'required|in_list[LOW,MEDIUM,HIGH,CRITICAL]',
        ];
         if(!$this->validate($rules)){
            return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
        }   

        $data=[
            'bugs_title'   =>$this->request->getPost('bugs_title'),
            'step_to_reproduce' =>$this->request->getPost('step_to_reproduce'),
            'severity' =>$this->request->getPost('severity'),
            'description' =>$this->request->getPost('description'),
            'status'=>'OPEN',
            'reporter_id'=>session('user_id'),
            
        ];

        $BugModel->save($data);
         return redirect()->to(base_url('reporterdashboard'));
    }

    public function developerdashboard(){
        if(!session()->get('isLoggedIn') || session()->get('role')!=='DEVELOPER'){
            return redirect()->to(base_url('login'));
        }
        $this->response->setHeader('cache-control','no-store','no-cache','must-revalidate','max-age=0');
        $this->response->setHeader('Pragma', 'no-cache');
        $this->response->setHeader('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');

        $BugModel=new BugModel();
        $data['bugs']=$BugModel->orderBy('bugs_id','DESC')->findAll();
        return view('BugReporter/developerdashboard',$data);
    }

     public function claimbug($bugs_id){
        if(!session()->get('isLoggedIn') || session()->get('role')!=='DEVELOPER'){
            return redirect()->to(base_url('login'));
        }
         $BugModel=new BugModel();
          $bug=$BugModel->find($bugs_id);

          if($bug && empty($bug['developer_id'])){
            $BugModel->update($bugs_id,[
            'developer_id'=>session('user_id'),
            ]);
          }
          return redirect()->to(base_url('developerdashboard'));    
    }

    public function updateExistingBug($bugs_id){
        if(!session()->get('isLoggedIn') || session()->get('role')!=='DEVELOPER'){
            return redirect()->to(base_url('login'));
        }
        $BugModel=new BugModel();
        $bug=$BugModel->find($bugs_id);
        if($bug && $bug['developer_id']== session('user_id')){
            $BugModel->update($bugs_id,[
                'status'=>$this->request->getPost('status'),
        ]);   
        }
      
         return redirect()->to(base_url('developerdashboard'));
    }
   

    public function leaddashboard(){
          if(!session()->get('isLoggedIn') || session()->get('role')!=='LEAD'){
            return redirect()->to(base_url('login'));
        }

         $this->response->setHeader('cache-control','no-store','no-cache','must-revalidate','max-age=0');
        $this->response->setHeader('Pragma', 'no-cache');
        $this->response->setHeader('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');

        $BugModel=new BugModel();
        $data['bugs']=$BugModel->orderBy('bugs_id','DESC')->findAll();
        return view('BugReporter/leaddashboard',$data);
    }

     public function closeBug($bugs_id){
       if(!session()->get('isLoggedIn') || session()->get('role')!=='LEAD'){
            return redirect()->to(base_url('login'));
        }
        $BugModel=new BugModel();
        $bug=$BugModel->find($bugs_id);
        if($bug && $bug['status']==='FIXED'){
            $BugModel->update($bugs_id,[
         'status'=>'CLOSED',
        'reopen_Reason'=>null,
        ]);
        }

        return redirect()->to(base_url('leaddashboard'));
    } 

    public function reopenReason($bugs_id){
         $this->response->setHeader('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
          $this->response->setHeader('Pragma', 'no-cache');
          $this->response->setHeader('Expires', 'Sat, 26 Jul 1997 05:00:00 GMT');

         if(!session()->get('isLoggedIn') || session()->get('role')!=='LEAD'){
            return redirect()->to(base_url('login'));
        }
        $BugModel=new BugModel();
        $data['bug']=$BugModel->find($bugs_id);
        return view('BugReporter/reopenReason',$data);
    }  
    public function submitReason($bugs_id){
        if(!session()->get('isLoggedIn') || session()->get('role')!=='LEAD'){
            return redirect()->to(base_url('login'));
        }
        $BugModel=new BugModel();
        $bug=$BugModel->find($bugs_id);
        if($bug && $bug['status']=='FIXED' ){
            $BugModel->update($bugs_id,[
            'reopen_Reason'=>$this->request->getPost('reopen_Reason'),
            'status'=>'OPEN'
             ]);
        }
          return redirect()->to(base_url('leaddashboard'));
    }
    public function selectRole()
{
    if (!session()->get('temp_google_user')) {
        return redirect()->to(base_url('loginForm'));
    }
    return view('BugReporter/select_role');
}

public function saveRole()
{
    $tempUser = session()->get('temp_google_user');
    $role     = $this->request->getPost('role');

    if (!$tempUser || !in_array($role, ['REPORTER', 'DEVELOPER', 'LEAD'], true)) {
        return redirect()->to(base_url('loginForm'));
    }

    $UserModel = new UserModel();
  $UserModel->insert([
    'username' => $tempUser['username'],
    'email'    => $tempUser['email'],
    'password' => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT),
    'role'     => $role,
]);


    $user = $UserModel->where('email', $tempUser['email'])->first();
    session()->remove('temp_google_user');

    session()->set([
        'user_id'    => $user['user_id'],
        'username'   => $user['username'],
        'email'      => $user['email'],
        'role'       => $user['role'],
        'isLoggedIn' => true,
    ]);

    return redirect()->to(base_url(strtolower($user['role']) . 'dashboard'));
}

}
//  $username = $this->request->getPost('role') is meant to fetch the selected value from that <select> dropdown,
// session()->set([...]): Saves data on the server and gives the user's browser a tiny cookie (a session ID) to match them to that data on future page loads.