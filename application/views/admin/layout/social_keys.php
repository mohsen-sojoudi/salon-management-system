<?php $this->load->view('admin/includes/head'); ?>
<div class="wrapper fullheight-side">
<?php $this->load->view('admin/includes/header');
$this->load->view('admin/includes/sidebar'); 
$this->load->view('admin/includes/navbar'); ?>

<!-- Page Content -->

<div class="main-panel">
    <div class="container">
        <div class="page-inner">
            <div class="page-header">
                <h4 class="page-title"><?php echo esc($page_title) ?></h4>
                <ul class="breadcrumbs">
                    <li class="nav-home">
                        <a href="<?php anchor_to(GENERAL_CONTROLLER . '/dashboard') ?>">
                            <i class="flaticon-home"></i>
                        </a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-left-arrow"></i>
                    </li>
                    <li class="nav-home">
                        <a href="<?php anchor_to(LAYOUT_CONTROLLER . '/social_keys') ?>">
                        <?php echo esc($page_title) ?>
                        </a>
                    </li>
                </ul>
            </div>
            <?php $this->load->view('admin/includes/alert'); ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-header">
                            <div class="card-title">افزودن/بروزرسانی کلید گوگل و فیس بوک شما</div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <form method="POST" action="<?php anchor_to(LAYOUT_CONTROLLER . '/social_keys') ?>">
                                        <div class="form-group">
                                            <label for="google-public">شماره مشتری گوگل</label>
                                            <input id="google-public" name="google-public" placeholder="Client ID" value="<?php echo esc($page_data['social_keys']['google_public']) ?>" type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label for="google-secret">کد مخفی گوگل</label>
                                            <input id="google-secret" name="google-secret" placeholder="Secret Key" value="<?php echo esc($page_data['social_keys']['google_secret']) ?>" type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <span>ورود به گوگل  <?php echo_if($page_data['social_keys']['google_status'], '<span class="text-success">فعال</span>', '<span class="text-danger">غیرفعال</span>') ?>.
                                        </div>
                                        <div class="form-group">
                                            <span>تنظیم تغییر مسیر بعد از ورود به گوگل به: <a target="_blank" href="<?php anchor_to(OAUTH_CONTROLLER . '/google') ?>"><span class="badge badge-danger"><?php anchor_to(OAUTH_CONTROLLER . '/google') ?></span></a></span>
                                            <a class="float-left" target="_blank" href="https://console.developers.google.com/apis/credentials"><span class="badge badge-danger">کلید ثبت نام گوگل</span></a>
                                        </div>
                                        <hr>
                                        <div class="form-group">
                                            <label for="facebook-public">کلید عمومی فیس بوک</label>
                                            <input id="facebook-public" name="facebook-public" placeholder="Public Key" value="<?php echo esc($page_data['social_keys']['facebook_public']) ?>" type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <label for="facebook-secret">کلید خصوصی فیس بوک</label>
                                            <input id="facebook-secret" name="facebook-secret" placeholder="Private Key" value="<?php echo esc($page_data['social_keys']['facebook_secret']) ?>" type="text" class="form-control">
                                        </div>
                                        <div class="form-group">
                                            <span>ورود به فیس بوک <?php echo_if($page_data['social_keys']['facebook_status'], '<span class="text-success">فعال</span>', '<span class="text-danger">غیرفعال</span>') ?>.
                                        </div>
                                        <div class="form-group">
                                            <span>تنظیم تغییر مسیر بعد از ورود به فیس بوک به: <a target="_blank" href="<?php anchor_to(OAUTH_CONTROLLER . '/facebook') ?>"><span class="badge badge-info"><?php anchor_to(OAUTH_CONTROLLER . '/facebook') ?></span></a></span>
                                            <a class="float-left" target="_blank" href="https://developers.facebook.com/apps"><span class="badge badge-info">کلید ثبت نام فیس بوک</span></a>
                                        </div>
                                        <hr>
                                        <div class="form-group">
                                            <input type="hidden" name="submit" value="Submit">
                                            <button type="submit" class="btn btn-success"><i class="fas fa-check mr-1"></i> بروزرسانی کلیدهای صفحات اجتماعی</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- End Page Content -->

</div>
<?php $this->load->view('admin/includes/foot'); ?>