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
                  <a href="<?php anchor_to(ADMINBLOG_CONTROLLER . '/add_post') ?>">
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
                     <div class="card-title">نوشته جدید</div>
                  </div>
				  <form action="<?php anchor_to(ADMINBLOG_CONTROLLER . '/add_post') ?>" method="POST" enctype="multipart/form-data">
					<div class="card-body">
						<div class="row">
							<div class="col-12">
								<div class="form-group">
                           <label for="title">عنوان <span class="text-danger">*</span></label>
                           <?php echo form_error('title', '<br><span class="text-danger">', '</span>'); ?>
                           <input class="form-control" type="text" id="title" name="title" placeholder="انتخاب عنوان عکس" value="<?php echo esc(set_value('title'), true)?>">
                        </div>
                        <div class="form-group">
                           <label for="description">متن نوشته <span class="text-danger">*</span></label>
                           <?php echo form_error('description', '<br><span class="text-danger">', '</span>'); ?>
                           <textarea id="service-content" name="description" class="form-control" placeholder="انتخاب توضیحات کوتاه عکس"><?php echo esc(set_value('description'), true)?></textarea>
                        </div>
								
								<div class="form-group">
									<label for="image">انتخاب عکس <span class="text-danger">*</span></label>
									<?php echo isset($imageError) ? '<div class="alert alert-danger">' . $imageError . '</div>' : '' ?>
									<div class="input-file input-file-image">
										<img class="img-upload-preview" src="<?php uploads('img/blog/default.png') ?>" alt="preview" width="600">

										<input for="image" type="file" class="form-control form-control-file" id="image" name="image">
										<label for="image" class="label-input-file btn btn-black btn-round">
											<span class="btn-label"><i class="fa fa-file-image"></i></span> بارگزاری عکس 
										</label>
									</div>
								</div>
								<div class="form-group">
                           <div class="custom-control custom-switch">
										<input <?php echo (isset($status) ? ($status == 1 ? "checked" : null) : "checked"); ?> id="status-check" name="status" type="checkbox" class="custom-control-input">
										<label class="custom-control-label lh-cs mb-0" for="status-check">وضعیت انتشار</label>
                           </div>
                        </div>
								
							</div>
						</div>
					</div>
					<div class="card-action">
						<input type="hidden" name="submit" value="Submit">
						<button type="submit" class="btn btn-success"><i class="fas fa-check mr-1"></i> افزودن نوشته</button>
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
<script type="text/javascript" src="<?php admin_assets('js/includes/blog.js') ?>"></script>
<script type="text/javascript" src="<?php admin_assets("js/includes/inputImageShow.js"); ?>"></script>
<script type="text/javascript" src="https://cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
<script type="text/javascript" src="<?php admin_assets('js/includes/editor.js') ?>"></script>
<?php $this->load->view('admin/includes/footEnd'); ?>