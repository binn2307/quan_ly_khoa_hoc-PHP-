<?php
if(!defined('_BIN')){
    die('Truy cập ko hợp lệ!');
}
$data = [
  'title' => 'Đăng ký tài khoản'
];
layout('header-auth',$data);


if(isPost()){
  $filter = filterData();
  $errors  = [];

  //  validate fullname
  if(empty(trim($filter['fullname']))){
    $errors['fullname']['required'] = 'Họ tên bắt buộc phải nhập';
  }else{
    if(strlen(trim($filter['fullname'])) < 5){
      $errors['fullname']['length'] = 'Họ tên phải nhiều hơn 5 kí tự';
    }
  }

  //  validate email
  if(empty(trim($filter['email']))){
    $errors['email']['required'] = 'Email bắt buộc phải nhập';
  }else{
    //  kiểm tra định dạng và email đã tồn tại trong db chưa
    if(!validateEmail(trim($filter['email']))){
      $errors['email']['isEmail'] = 'Email không đúng định dạng';
    }else{
    $email = $filter['email'];
    //  lấy số bản ghi trùng với email đang register
    //  nếu >  0 thì có nghĩa mail đã tồn tại rồi
    $checkMail = getRow("SELECT * FROM user WHERE email = '$email'");
    if($checkMail > 0){
      $errors['email']['check'] = 'Email đã tồn tại';
    }
    }
  }

  //  validate phone
  if(empty(trim($filter['phone']))){
    $errors['phone']['required'] = 'SDT bắt buộc phải nhập';
  }else {
    //  kiểm tra định dạng phone
    if(!validatePhone(trim($filter['phone']))){
      $errors['phone']['isPhone'] = 'SDT không đúng định dạng';
    }
  }

  //  validate password
  if(empty(trim($filter['password']))){
    $errors['password']['required'] = 'Mật khẩu bắt buộc phải nhập';
  }else{
    //  mật khẩu phải lớn hơn 6 ký tự
    if(strlen(trim($filter['password'])) < 6){
      $errors['password']['length'] = 'Mật khẩu phải có độ dài từ 6 ký tự';
    }
  }

  //  validate confirm_password
  if(empty(trim($filter['confirm_password']))){
    $errors['confirm_password']['required'] = 'Vui lòng nhập vào ô nhập lại mật khẩu';
  }else{
    if(trim($filter['confirm_password']) !== trim($filter['password'])){
      $errors['confirm_password']['like'] = 'Mật khẩu nhập lại không khớp';
    }
  }

  if(empty($errors)){

    $activeToken = sha1(uniqid().time());
    $data = [
      'fullname' => $filter['fullname'],
      'email'    => $filter['email'],
      'phone'    => $filter['phone'],
      'password' => password_hash($filter['password'],PASSWORD_DEFAULT), //Mã hóa mật khẩu
      'active_token' => $activeToken,
      'group_id'     => 1,
      'created_at'   => date('Y:m:d H:i:s')
    ];

    $insertStatus = insert('user',$data);

    if($insertStatus){

    //  Gửi email
    $emailTo = $filter['email'];
    $subject = 'Kích hoạt tài khoản hệ thống BIN!!';
    $content = 'Chúc mừng bạn đã đăng ký thành công tài khoản tại BIN COURSE. <br>';
    $content .= 'Để kích hoạt tài khoản, vui lòng nhấn vào đường link bên dưới: <br>';
    $content .= _HOST_URL . '/?module=auth&action=active&token=' . $activeToken . '<br>';
    $content .= 'Cảm ơn các bạn đã ủng hộ!';
    sendEmail($email,$subject,$content);

    setSessionFlash('mess','Đăng ký thành công, vui lòng kích hoạt tài khoản gmail!');
    setSessionFlash('mess_type','success');
    }else{
    setSessionFlash('mess','Đăng ký không thành công!');
    setSessionFlash('mess_type','danger');
    }
  }else{
    setSessionFlash('mess','Dữ liệu không hợp lệ, vui lòng kiểm tra lại!');
    setSessionFlash('mess_type','danger');
  }
  setSessionFlash('oldData',$filter);
  setSessionFlash('errors',$errors);
}

$mess = getSessionFlash('mess');
$mess_type = getSessionFlash('mess_type');
$oldData  = getSessionFlash('oldData');
$errorsArr = getSessionFlash('errors');

?>

<section class="vh-100">
  <div class="container-fluid h-custom">
    <div class="row d-flex justify-content-center align-items-center h-100">
      <div class="col-md-9 col-lg-6 col-xl-5">
        <img src="<?php echo _HOST_URL_TEMPLATES; ?>/assets/image/draw2.webp"
          class="img-fluid" alt="Sample image">
      </div>
      <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
        <?php getMess($mess, $mess_type); ?>
        <form method="POST" action="" enctype="multipart/form-data">
          <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
            <p class="lead fw-normal mb-4 me-3">Đăng ký tài khoản</p>
          </div>
          <!-- NAME, EMAIL, PHONE, PASS, REPASS -->
           <!-- NAME -->
          <div data-mdb-input-init class="form-outline mb-4">
            <input type="text" name="fullname" value="<?php echo reloadData($oldData, 'fullname');  ?>" class="form-control form-control-lg"
              placeholder="Họ tên " />  
              <?php echo formError($errorsArr, 'fullname'); ?>
          </div>
          <!-- EMAIL -->
          <div data-mdb-input-init class="form-outline mb-4">
            <input type="email" name="email" value="<?php echo reloadData($oldData, 'email');  ?>" class="form-control form-control-lg"
              placeholder="Địa chỉ email" />
              <?php echo formError($errorsArr, 'email'); ?>    
          </div>
          <!-- PHONE -->
          <div data-mdb-input-init class="form-outline mb-4">
            <input type="text" name="phone" value="<?php echo reloadData($oldData, 'phone');  ?>" class="form-control form-control-lg"
              placeholder="Số điện thoại" /> 
              <?php echo formError($errorsArr, 'phone'); ?>         
          </div>
          <!-- Password input -->
          <div data-mdb-input-init class="form-outline mb-3">
            <input type="password" name="password" value="<?php echo reloadData($oldData, 'password');  ?>" id="form3Example4" class="form-control form-control-lg"
              placeholder="Nhập mật khẩu" />
              <?php echo formError($errorsArr, 'password'); ?> 
          </div>
          <!-- REPASSWORD -->
          <div data-mdb-input-init class="form-outline mb-4">
            <input type="password" name="confirm_password" class="form-control form-control-lg"
              placeholder="Nhập lại mật khẩu" />  
              <?php echo formError($errorsArr, 'confirm_password'); ?>       
          </div>
          <div class="text-center text-lg-start mt-4 pt-2">
            <button  type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg"
              style="padding-left: 2.5rem; padding-right: 2.5rem;">Đăng ký</button>
            <p class="small fw-bold mt-2 pt-1 mb-0">Bạn đã có tài khoản? <a href=" <?php echo _HOST_URL; ?>?module=auth&action=login"
                class="link-danger">Đăng nhập</a></p>
          </div>

        </form>
      </div>
    </div>
  </div>
</section>

<?php
    layout('footer');
?>