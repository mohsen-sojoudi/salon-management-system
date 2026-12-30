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
                        <a href="<?php anchor_to(BOOKINGS_CONTROLLER) ?>">
                        <?php echo esc($page_title) ?>
                        </a>
                    </li>
                </ul>
            </div>
            <?php $this->load->view('admin/includes/alert'); ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-striped mt-3">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">خدمت</th>
                                            <th scope="col">آرایشگر</th>
                                            <th scope="col">تاریخ</th>
                                            <th scope="col">ساعت</th>
                                            <th scope="col">بزرگسال</th>
                                            <th scope="col">خردسال</th>
                                            <th scope="col">مشتری</th>
                                            <th scope="col">جمع فاکتور</th>
                                            <th scope="col">وضعیت خدمت</th>
                                            <th scope="col">وضعیت پرداخت</th>
                                            <th scope="col" class="text-right">عملیات</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if(!$bookings){?>
                                            <tr>
                                                <td colspan="11" class="text-center"><h4 class="text-muted">قرارملاقاتی موجود نیست</h4></td>
                                            </tr>
                                        <?php } else{?>
                                        <?php foreach ($bookings as $booking ){ ?>
                                        <tr>
                                            <td><?php echo esc($booking['id'], true) ?></td>
                                            <td><?php echo esc($booking['title'], true) ?></td>
                                            <td><?php if($booking['agents_id']==0 ||$booking['agents_id']==''){echo 'هر آرایشگری';}else{echo esc($booking['agentName'], true);} ?></td>
                                            <td><?php
											$arr_parts = explode('-', $booking['date']);
											$gYear  = $arr_parts[2];$gMonth = $arr_parts[0];$gDay   = $arr_parts[1];
											$current_jdate = $this->jdf->gregorian_to_jalali($gYear, $gMonth, $gDay, '-');
											echo $current_jdate;
											?></td>
                                            <td><?php echo esc($booking['timing'], true) ?></td>
                                            <td><?php echo esc($booking['adults'], true) ?></td>
                                            <td><?php echo esc($booking['childrens'], true) ?></td>
                                            <td><?php echo esc($booking['fullName'], true) ?></td>
                                            <td><?php echo ($booking['adults'] + $booking['childrens'])*$booking['price'].' تومان' ?></td>
                                            <td><?php if($booking['serviceStatus'] == '' || $booking['serviceStatus'] == '0'){ echo '<span class="badge badge-warning">درانتظار</span>'; } else if($booking['serviceStatus'] == '1') { echo '<span class="badge badge-success">تایید</span>'; } else if($booking['serviceStatus'] == '2') { echo '<span class="badge badge-secondary">لغو</span>'; } ?></td>
                                            <td><?php if(!$booking['paymentStatus']){ echo '<span class="badge badge-danger">بدهکار</span>'; } else { echo '<span class="badge badge-success">پرداخت شده</span>'; } ?></td>
                                            <td class="text-right">
                                                <div class="dropdown">
                                                    <button type="button" class="btn btn-secondary btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                        <i class="fas fa-ellipsis-h"></i>
                                                    </button>
                                                    <div class="dropdown-menu dropdown-menu-right">
                                                        <?php if($booking['serviceStatus'] != '2' && !$booking['paymentStatus']) { ?>
                                                        <a href="<?php anchor_to(BOOKINGS_CONTROLLER . '/bookingPay/' . esc($booking['id'], true). '/true') ?>" class="btn btn-link btn-primary dropdown-item">پرداخت</a>
                                                        <?php } ?>
                                                        <?php if($booking['serviceStatus'] != '2' && !$booking['serviceStatus']) { ?>
                                                        <a href="<?php anchor_to(BOOKINGS_CONTROLLER . '/bookingConfirm/' . esc($booking['id'], true). '/true') ?>" class="btn btn-link btn-primary dropdown-item">تایید</a>
                                                        <?php } ?>
                                                        <?php if($booking['serviceStatus'] != '2' && !$booking['serviceStatus']) { ?>
                                                        <a href="<?php anchor_to(BOOKINGS_CONTROLLER . '/bookingCancel/' . esc($booking['id'], true). '/true') ?>" class="btn btn-link btn-primary dropdown-item">لغو</a>
                                                        <?php } ?>
                                                        <button type="button" class="btn btn-link btn-danger dropdown-item deleteBookings" value="<?php echo esc($booking['id'], true) ?>">حذف</button>
                                                    </div>
                                                </div>   
                                            </td>
                                        </tr>
                                        <?php }} ?>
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
<script type="text/javascript" src="<?php admin_assets('js/includes/alerts.js') ?>"></script>
<?php $this->load->view('admin/includes/footEnd'); ?>