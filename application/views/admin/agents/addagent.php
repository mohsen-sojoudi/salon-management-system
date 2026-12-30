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
                        <a href="<?php anchor_to(AGENTS_CONTROLLER) ?>">تمام آرایشگران</a>
                    </li>
                    <li class="separator">
                        <i class="flaticon-left-arrow"></i>
                    </li>
                    <li class="nav-home">
                        <?php echo esc($page_title) ?>
                    </li>
                </ul>
            </div>
            <?php $this->load->view('admin/includes/alert'); ?>
            <div class="row">
                <div class="col-md-12">
                    <form enctype="multipart/form-data"  method="POST" action="<?php anchor_to(AGENTS_CONTROLLER . '/addagent') ?>">
                        <div class="card">
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="agentName">نام آرایشگر <span class="text-danger">*</span></label>
                                    <?php echo form_error('agentName', '<br><span class="text-danger">', '</span>'); ?>
                                    <input class="form-control" type="text" id="agentName" name="agentName" placeholder="نام آرایشگر" value="<?php echo set_value('agentName')?>">
                                </div>
                                <div class="form-group">
                                    <label for="agentDescription">توضیح در مورد آرایشگر <span class="text-danger">*</span></label>
                                    <?php echo form_error('agentDescription', '<br><span class="text-danger">', '</span>'); ?>
                                    <textarea id="service-content" name="agentDescription" class="form-control"><?php echo set_value('agentDescription')?></textarea>
                                </div>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="experience">سابقه (به سال) <span class="text-danger">*</span></label>
                                                    <?php echo form_error('experience', '<br><span class="text-danger">', '</span>'); ?>
                                                    <input value="1" min="1" step="1" class="form-control" type="number" id="service-price" name="experience" placeholder="سابقه کار" value="<?php echo set_value('experience')?>">
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="totalBookings">تعداد وقت ها <span class="text-danger">*</span></label>
                                                    <?php echo form_error('totalBookings', '<br><span class="text-danger">', '</span>'); ?>
                                                    <input value="1"  min="1" step="1" class="form-control" type="number" id="totalBookings" name="totalBookings" placeholder="تعداد وقت ها" value="<?php echo set_value('totalBookings')?>">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="site-logo">انتخاب عکس <span class="text-danger">*</span></label>
                                            <div class="text-danger mb-3"><b>ابعاد عکس باید کمتر از 500 در 500 باشد</b></div>
                                            <?php echo isset($logo_error) ? '<div class="alert alert-danger">' . $logo_error . '</div>' : '' ?>
                                            <div class="input-file input-file-image">
                                                <img class="img-upload-preview" src="<?php admin_assets('img/150x150.png');?>" alt="preview" width="150">

                                                <input for="site-logo" type="file" class="form-control form-control-file" id="site-logo" name="site-logo">
                                                <label for="site-logo" class="label-input-file btn btn-black btn-round">
                                                    <span class="btn-label"><i class="fa fa-file-image"></i></span> بارگزاری عکس
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <div class="card-footer">
                                <div class="form-group text-left">
                                    <input type="hidden" name="submit" value="Submit">
                                    <a href="<?php anchor_to(AGENTS_CONTROLLER . '/services'); ?>" class="btn btn-danger text-white mr-4"><i class="fas fa-arrow-right mr-1"></i> بازگشت</a>
                                    <button class="btn btn-success"><i class="fas fa-plus mr-1"></i> ثبت آرایشگر</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- End Page Content -->

</div>
<?php $this->load->view('admin/includes/foot'); ?>
    <script src="<?php admin_assets("js/bootstrap-input-spinner.js"); ?>"></script>
    <script src="<?php admin_assets("js/plugin/moment/moment.min.js"); ?>"></script>
    <script src="<?php admin_assets("js/plugin/datepicker/bootstrap-datetimepicker.min.js"); ?>"></script>
    <script src="<?php admin_assets("js/includes/services.js"); ?>"></script>
    <script src="<?php admin_assets("js/includes/inputImageShow.js"); ?>"></script>
    <script type="text/javascript" src="https://cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
    <script type="text/javascript" src="<?php admin_assets('js/includes/editor.js') ?>"></script>
<?php $this->load->view('admin/includes/footEnd'); ?>