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
                        <a href="<?php anchor_to(ADMINBLOG_CONTROLLER) ?>">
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
                            <div class="card-title float-right">تمام نوشته ها</div>
                            <a href="<?php anchor_to(ADMINBLOG_CONTROLLER . '/add_post') ?>" class="btn btn-primary float-left"><i class="fas fa-plus mr-2"></i> نوشته جدید</a>
                            <span class="custom-control custom-switch mt-2 ml-3 float-left">
                                <form action="<?php anchor_to(ADMINBLOG_CONTROLLER . '/blogStatus') ?>" method="POST">
                                    <input <?php echo (isset($blogStatus['bstatus']) ? ($blogStatus['bstatus'] == 1 ? "checked" : null) : "checked"); ?> id="blogStatus" name="status" type="checkbox" class="custom-control-input">
                                <label class="custom-control-label lh-cs mb-0" for="blogStatus">مشاهده بلاگ</label>
                                </form>
                            </span>
                            <span id="statusChanged" style="display:none" class="float-left mt-2 text-success mr-3">وضعیت با موفقیت تغییر کرد.</span>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped mt-3">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">نام</th>
                                            <th scope="col">توضیحات</th>
                                            <th scope="col">تاریخ نوشته</th>
                                            <th scope="col">وضعیت</th>
                                            <th scope="col">عملیات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!$blogLists){?>
                                            <tr>
                                                <td colspan="6" class="text-center"><h4 class="text-muted">خدمتی یافت نشد</h4></td>
                                            </tr>
                                        <?php } else{?>
                                        <?php foreach ($blogLists as $blogList ){ ?>
                                        <tr>
                                            <td><?php echo esc($blogList['id'], true) ?></td>
                                            <td><?php echo word_limiter(esc($blogList['title'], true), 8) ?></td>
                                            <td><?php echo word_limiter(esc($blogList['description'], true), 15) ?></td>
                                            <td width="12%"><?php 
											$current_gdate = date("Y-m-d", strtotime($blogList['datetime_added']));
											$arr_parts = explode('-', $current_gdate);
											$gYear  = $arr_parts[0];$gMonth = $arr_parts[1];$gDay   = $arr_parts[2];
											$current_jdate = $this->jdf->gregorian_to_jalali($gYear, $gMonth, $gDay, '-');
											echo $current_jdate;
											?></td>
                                            <td>
                                                <?php 
                                                    if($blogList['status'] == 1){echo '<span class="badge badge-success">انتشار</span?>';}
                                                    if($blogList['status'] == 2){echo '<span class="badge badge-danger">عدم انتشار</span?>';}
                                                ?>
                                            </td>
                                            <td class="d-flex justify-content-center align-items-center">
                                                <a href="<?php anchor_to(ADMINBLOG_CONTROLLER . '/edit_post/' . $blogList['id']) ?>" data-toggle="tooltip" data-placement="top" title="ویرایش نوشته" class="btn btn-link btn-primary btn-lg">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-link btn-danger delete_post" value="<?php echo esc($blogList['id'], true) ?>" data-toggle="tooltip" data-placement="top" title="حذف"><i class="fa fa-times"></i></button>
                                            </td>
                                        </tr>
                                        <?php } }?>
                                    </tbody>
                                </table>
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
<script type="text/javascript" src="<?php admin_assets('js/plugin/sweetalert/sweetalert.min.js') ?>"></script>
<script type="text/javascript" src="<?php admin_assets('js/includes/blog.js'); ?>"></script>
<script type="text/javascript" src="<?php admin_assets('js/includes/alerts.js') ?>"></script>
<?php $this->load->view('admin/includes/footEnd'); ?>