<?php $theme_view('includes/head'); ?>
<?php $theme_view('includes/headEnd'); ?>
<?php $theme_view('includes/header'); ?>
	
	<div class="mainSection endUser">
		<div class="container">
            <div class="profileSetting selectionBoxMain clearfix">
                <h1 class="profileTitle"><?php echo esc($title, true); ?></h1>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">خدمت</th>
                                <th scope="col">نام آرایشگر</th>
                                <th scope="col">تاریخ</th>
                                <th scope="col">ساعت</th>
                                <th scope="col">بزرگسال</th>
                                <th scope="col">خردسال</th>
                                <th scope="col">جمع فاکتور</th>
                                <th scope="col">وضعیت خدمت</th>
                                <th scope="col">وضعیت پرداخت</th>
                                <?php if($stripe['status'] == 1){ ?><th scope="col">عملیات</th><?php } ?>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if(!$bookings){?>
                                <tr>
                                    <td colspan="9" class="text-center"><h4 class="text-muted">No Booking Found</h4></td>
                                </tr>
                            <?php } else{?>
                            <?php foreach ($bookings as $booking ){ ?>
                                <tr>
                                    <th scope="row"><?php echo esc($booking['id'], true); ?></th>
                                    <td><?php echo esc($booking['title'], true); ?></td>
                                    <td><?php if($booking['agentId'] == 0){ echo 'هر آرایشگری'; }else{ echo esc($booking['agentName'], true); } ?></td>
                                    <td><?php echo esc($booking['date'], true); ?></td>
                                    <td><?php echo esc($booking['timing'], true) ?></td>
                                    <td><?php echo esc($booking['adults'], true) ?></td>
                                    <td><?php echo esc($booking['childrens'], true) ?></td>
                                    <td><?php echo (esc($booking['adults'], true) + esc($booking['childrens'], true))*esc($booking['price'], true).' تومان' ?></td>
                                    <td><?php if(esc($booking['serviceStatus'], true) == '' || esc($booking['serviceStatus'], true) == '0'){ echo '<span class="badge badge-warning">درانتظار</span>'; } else if(esc($booking['serviceStatus'], true) == '1') { echo '<span class="badge badge-success">تایید</span>'; } else if(esc($booking['serviceStatus'], true) == '2') { echo '<span class="badge badge-secondary">لغو</span>'; } ?></td>
                                    <td><?php if(!esc($booking['orderId'],true)){ echo '<span class="badge badge-danger">بدهکار</span>'; } else { echo '<span class="badge badge-success">پرداخت شده</span>'; } ?></td>
                                    <?php if($stripe['status'] == 1){ ?>
                                        <td><?php if(!esc($booking['orderId'],true)){ echo '<a href="'.base_url('userbooking/paynow/'.esc($booking['id'], true)).'" class="btn btn-outline-primary btn-sm">پرداخت کن!</span>'; } else { echo '<a target="_blank" href="'.esc($booking['receipt_url'],true).'" class="btn btn-primary btn-sm">فاکتور</span>'; } ?></td>
                                    <?php } ?>

                                </tr>
                            <?php }} ?>
                        </tbody>
                    </table>
                </div>
            </div>



		</div>
	</div>
	<!-- /mainSection -->
	
<?php $theme_view('includes/foot'); ?>

<?php $theme_view('includes/footEnd'); ?>