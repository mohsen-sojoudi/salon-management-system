<?php $this->load->view('admin/includes/head'); ?>
<div class="wrapper fullheight-side">
<?php $this->load->view('admin/includes/header');
$this->load->view('admin/includes/sidebar'); 
$this->load->view('admin/includes/navbar'); ?>

<div class="main-panel">
   <div class="container">
      <div class="page-inner">
         <div class="page-header">
            <h4 class="page-title">ساخت برگه</h4>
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
                  <a href="<?php anchor_to(LAYOUT_CONTROLLER . '/pages') ?>">
                  تنظیمات برگه ها
                  </a>
               </li>
               <li class="separator">
                  <i class="flaticon-left-arrow"></i>
               </li>
               <li class="nav-home">
                  <a href="<?php anchor_to(LAYOUT_CONTROLLER . '/create_page') ?>">
                  <?php echo esc($page_title, true) ?>
                  </a>
               </li>
            </ul>
         </div>
         <?php $this->load->view('admin/includes/alert'); ?>
         <div class="row">
            <div class="col-md-12">
               <div class="card">
                  <div class="card-header">
                     <div class="card-title">ساخت برگه جدید</u></div>
                  </div>
				<div class="card-body">
					<div class="row">
						<div class="col-12">
                           <form method="POST" action="<?php anchor_to(LAYOUT_CONTROLLER . '/create_page') ?>">
                                <div class="form-group">
                                    <label for="page-title">عنوان <span class="text-danger">*</span></label>
                                    <?php echo form_error('page-title', '<br><span class="text-danger">', '</span>'); ?>
                                    <input class="form-control" type="text" id="page-title" name="page-title" placeholder="انتخاب عنوان برگه">
                                </div>
                                <div class="form-group">
                                    <label for="page-permalink">پیوند یکتا</label>
                                    <?php echo form_error('page-permalink', '<br><span class="text-danger">', '</span>'); ?>
                                    <input class="form-control" type="text" id="page-permalink" name="page-permalink" placeholder="انتخاب پیوند یکتا برگه">
                                    <small>برای ساختن خودکار این فیلد را خالی بگذارید.</small>
                                </div>
                                <div class="form-group">
                                    <label for="page-content">محتوا <span class="text-danger">*</span></label>
                                    <?php echo form_error('page-content', '<br><span class="text-danger">', '</span>'); ?>
                                    <textarea id="service-content" name="page-content" class="form-control"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="page-position">انتخاب موقعیت <span class="text-danger">*</span></label>
                                    <?php echo form_error('page-position', '<br><span class="text-danger">', '</span>'); ?>
                                    <select class="form-control" name="page-position" id="page-position">
                                       <option selected value="1">هدر</option>
                                       <option value="2">فوتر</option>
                                       <option value="3">هردو</option>
                                    </select>
                                </div>
                                <div class="form-group float-left">
                                    <input type="hidden" name="submit" value="Submit">
                                    <a href="<?php anchor_to(LAYOUT_CONTROLLER . '/pages'); ?>" class="btn btn-danger text-white"><i class="fas fa-arrow-right mr-1"></i> بازگشت</a>
                                    <button class="btn btn-success"><i class="fas fa-plus mr-1"></i> ساخت برگه</button>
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
<!-- End Page Content -->
</div>
<?php $this->load->view('admin/includes/foot'); ?>
<script type="text/javascript" src="https://cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
<script type="text/javascript" src="<?php admin_assets('js/includes/editor.js') ?>"></script>
<?php $this->load->view('admin/includes/footEnd'); ?>