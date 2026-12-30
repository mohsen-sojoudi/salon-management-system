<?php $this->load->view('admin/includes/head'); ?>
<div class="wrapper fullheight-side">
<?php $this->load->view('admin/includes/header');
$this->load->view('admin/includes/sidebar'); 
$this->load->view('admin/includes/navbar'); ?>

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
                  <a href="<?php anchor_to(LAYOUT_CONTROLLER . '/email') ?>">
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
                     <div class="card-title">بروزرسانی تنظیمات ایمیل</div>
                  </div>
				  <form action="<?php anchor_to(LAYOUT_CONTROLLER . '/email') ?>" method="POST">
					<div class="card-body">
						<div class="row">
							<div class="col-12">
								<div class="form-group">
                                    <label for="site-smtp-email">ایمیل تماس <span class="text-danger">*</span></label>
                                    <?php echo form_error('site-smtp-email', '<br><span class="text-danger">', '</span>') ?>
                                    <input type="email" id="site-smtp-email" name="site-smtp-email" value="<?php echo esc($page_data['email']['email']) ?>" class="form-control">
									<small>این ایمیل به عنوان ایمیل تماس استفاده می شود.</small>
                                </div>
                                <div class="form-group">
                                    <div class="custom-control custom-switch">
                                        <input <?php echo_if($page_data['email']['status'], 'checked') ?> id="smtp-status-check" name="site-smtp-status" type="checkbox" class="custom-control-input">
                                        <label class="custom-control-label" for="smtp-status-check">وضعیت SMTP</label>
                                    </div>
                                    <small>تنظیمات SMTP <span class="text-danger">ضروری است</span> اگر وضعیت به فعال تغییر یابد.</small>
                                </div>
                                <div id="smtp-settings-container" class="<?php echo_if(!$page_data['email']['status'], 'd-none') ?>">
                                    <div class="form-group">
                                        <label for="site-smtp-host">هاست SMTP</label>
                                        <?php echo form_error('site-smtp-host', '<br><span class="text-danger">', '</span>') ?>
                                        <input placeholder="هاست SMTP" type="text" id="site-smtp-host" name="site-smtp-host" value="<?php echo esc($page_data['email']['host']) ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="site-smtp-port">پورت SMTP</label>
                                        <?php echo form_error('site-smtp-port', '<br><span class="text-danger">', '</span>') ?>
                                        <input placeholder="پورت SMTP" type="number" id="site-smtp-port" name="site-smtp-port" value="<?php echo esc($page_data['email']['port']) ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="site-smtp-username">نام کاربری SMTP</label>
                                        <?php echo form_error('site-smtp-username', '<br><span class="text-danger">', '</span>') ?>
                                        <input placeholder="نام کاربری SMTP" type="text" id="site-smtp-username" name="site-smtp-username" value="<?php echo esc($page_data['email']['username']) ?>" class="form-control">
                                    </div>
                                    <div class="form-group">
                                        <label for="site-smtp-password">رمز SMTP</label>
                                        <?php echo form_error('site-smtp-password', '<br><span class="text-danger">', '</span>') ?>
                                        <input placeholder="رمز SMTP" type="text" id="site-smtp-password" name="site-smtp-password" value="<?php echo esc($page_data['email']['password']) ?>" class="form-control">
                                    </div>
                                </div>
							</div>
						</div>
					</div>
					<div class="card-action">
						<input type="hidden" name="submit" value="Submit">
						<button type="submit" class="btn btn-success"><i class="fas fa-check mr-1"></i> بروزرسانی تنظیمات ایمیل</button>
					</div>
				  </form>
               </div>
            </div>
         </div>
      </div>
   </div>
</div>
<!-- End Page Content -->
</div>
<?php $this->load->view('admin/includes/foot'); ?>