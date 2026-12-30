<?php $theme_view('includes/head'); ?>
<link rel="stylesheet" href="<?php $assets('css/lightbox.css'); ?>">
<?php $theme_view('includes/headEnd'); ?>
<?php $theme_view('includes/header'); ?>
	
	<div class="mainSection" id="home">
		<div class="container">
			<div class="row">
				<div class="col-lg-7">
					<h1>سالن زیبایی ملیکا رضوانی</h1>
					<p>ما منتظرت هستیم. لطفاً اینجا وقت بگیرید.<p>
					<?php if($added = $this->session->flashdata('added')){
						$added_class = $this->session->flashdata('added_class');
					?>
						<div class="alert <?php echo esc($added_class, true);?>"><?php echo esc($added, true);?></div>
					<?php
					}
					?>
					<div class="selectionBoxMain">
						<form id="serviceUserForm" method="post" action="<?php echo base_url('homepage/submitData');?>">
						<div class="formDataMain">
							<div class="singleInput form-group">
								<select class="custom-select selectBookNow" id="selectBookNow" name="serviceTitle" required>
									<option value="">انتخاب خدمت</option>
									<?php foreach ($serviceList as $servList ){ ?>
										<option value="<?php echo esc($servList['id'], true)?>" label="<?php echo esc($servList['title'], true)?>"><?php echo esc($servList['title'], true)?></option>
									<?php }?>
								</select>
								<span class="iconbadge"><span class="icon-shop"></span></span>
								<span class="iconArrow"><span class="icon-cheveron-down"></span></span>
							</div>
							<small id="sTitleError" class="form-text text-danger d-none">لطفا حداقل یک خدمت را انتخاب نمایید</small>
							<div class="row">
								<div class="col-lg-6">
									<div class="form-group">
										<label for="">بزرگسال</label>
										<input id="adultsVal" disabled data-attr="" type="number" value="0" min="1" step="1" name="serviceAdult"/>
									</div>
								</div>
								<div class="col-lg-6">
									<div class="form-group">
										<label for="">کودک</label>
										<input id="childVal" disabled data-attr="" type="number" value="0" min="0" step="1" name="serviceChildren"/>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-lg-6">
									<label for="">تاریخ مراجعه</label>
									<div class="calendarClickMenu singleInput form-group">
										<div class="calendarInnerText"><i class="icon-calendar2"></i>
											<input type="text" placeholder="تاریخ مراجعه" class="form-control dateTimePickerInput" id="datepicker" disabled="disabled" name="serviceDate" required>
										</div>
									</div>
									<small id="dateError" class="form-text text-danger d-none">لطفا تاریخ مراجعه را انتخاب کنید.</small>
									<small id="notimeError" class="form-text text-danger d-none">زمانی برای این روز وجود ندارد. تاریخ دیگری را انتخاب کنید</small>
								</div>
								<div class="col-lg-6">
									<label for="">ساعت مراجعه</label>
									<div class="singleInput form-group">
										<select class="custom-select" id="userSelectTiming" name="serviceTiming" disabled="disabled" required>
											<option value="0">انتخاب ساعت</option>
										</select>
										<span class="iconbadge"><span class="icon-time"></span></span>
										<span class="iconArrow"><span class="icon-cheveron-down"></span></span>
									</div>
									<small id="timeError" class="form-text text-danger d-none">لطفا ساعت مراجعه را انتخاب کنید.</small>
								</div>
							</div>
							<label id="selectAgentLabel" class="d-none">انتخاب آرایشگر</label>
							<div class="selectAgentMain"></div>
							<div class="btn btn-dark formSubmitBtn disabled" disabled="disabled" id="formContinue">ادامه</div>
						</div>
						<!-- /formDataMain -->
						<div class="alert alert-info" id="alreadyBooked" style="display:none">برای این روز/ساعت شما خدمت خود را رزرو کرده اید.</div>
						<div class="afterContinueMain d-none">
							<div class="afterContinue">
								<img class="serviceImg" src="" alt="">
								<ul class="serviceDetail">
									<li><h5><span id="serviceTitle"></span></h5></li>
									<li><span class="labels">نام آرایشگر:</span> <span id="agentName"></span></li>
									<li><span class="labels">روز:</span> <span id="selectedDate"></span></li>
									<li><span class="labels">ساعت:</span> <span id="selectedTime"></span></li>
									<li><span class="labels">تعداد همراه:</span> <span id="selectedAdults"></span> بزرگسال - <span id="selectedChildrens"></span> کودک</li>
									<li><span class="labels">هزینه خدمت:</span> <span id="servicePersonPrice"> تومان</span></li>
									<li><span class="labels">جمع کل:</span> <span id="serviceTotalPrice"></span> تومان</li>
								</ul>
							</div>
							<div class="btn btn-outline-danger btn-block m-t-15 formChange">تغییر فاکتور</div>
							<hr>
							<?php if(!$this->session->userdata('id')){ ?>
								<div class="form-group">
									<label for="fullName">نام شما</label>
									<div class="singleInput">
										<input type="text" id="input-userFullName" class="form-control selectBookNow" placeholder="نام شما" name="userFullName">
									</div>
									<div id="error"></div>
								</div>
								<div class="form-group">
									<label for="userEmail">ایمیل</label>
									<div class="singleInput">
										<input type="email" id="input-userEmail" class="form-control selectBookNow" placeholder="user@email.com" name="userEmail">
									</div>
									<div id="error"></div>
								</div>
								<div class="form-group">
									<label for="userPhone">موبایل</label>
									<div class="singleInput">
										<input type="text" id="input-userPhone" class="form-control selectBookNow" placeholder="09...." name="userPhone">
									</div>
									<div id="error"></div>
								</div>
							<?php } ?>
							<?php if($this->session->userdata('id') && !$userinfo['phone']){ ?>
								<div class="form-group">
									<label for="userPhone">موبایل</label>
									<div class="singleInput">
										<input type="text" id="input-userPhone" class="form-control selectBookNow" placeholder="09...." name="userPhone">
									</div>
									<div id="error"></div>
								</div>
							<?php } ?>
							<!-- -->
							<label for="">روش پرداخت</label>
							<div class="singleInputform form-group">
								<select class="custom-select" name="selectPayment" id="selectMethod" required>
									<option value="0" selected>نقدی</option>
									<?php if($stripe['status'] == 1 && $stripe['stripe_publishable_key'] && $stripe['stripe_api_key']){ ?><option value="1">اعتباری</option><?php } ?>
								</select>
								<span class="iconbadge"><span class="icon-credit-card"></span></span>
								<span class="iconArrow"><span class="icon-cheveron-down"></span></span>
							</div>
							<div id="payment-card" data-val="1" class="d-none">
								<div id="card-element"><!-- A Stripe Element will be inserted here. --></div>
								<!-- Used to display form errors. -->
								<small id="card-errors" role="alert" class="form-text text-danger"></small>
							</div>
							<!-- -->
							<button class="btn btn-dark formSubmitBtn btn-block" type="submit" id="serviceSubmit" name="submit">
								<span class="loaderBeforeSubmit">ثبت وقت</span>
								<div class="stage d-none"><div class="dot-floating"></div></div>
							</button>
						</div>
						<!-- /afterContinueMain -->
						</form>
					</div>
					<!-- /selectionBoxMain -->
				</div>
			</div>
		</div>
		<div class="<?php echo_if($ads['top']['status'], 'p-t-40') ?>">
			<?php $theme_view('includes/top-ad') ?>
		</div>
	</div>
	<!-- /mainSection -->

	<div class="ourServicesSection" id="ourServices">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 text-center mx-auto">
					<h2>خدمات ما</h2>
					<p>به راحتی می توانید از طریق سبد خرید خدمات خود را رزرو کنید.</p>
				</div>
			</div>
			<!-- /row -->
			<div class="row">
				<?php foreach ($serviceList as $servList ){ ?>
					
					<div class="col-lg-4 col-md-6 mx-auto text-center">
						<div class="servicesBox">
							<div class="servicesThumb" style="background-image: url(<?php uploads("img/".$servList['image']);?>)">
							</div><!-- /.servicesThumb -->
							<h4><?php echo esc($servList['title'], true)?></h4>
							<div class="serviceInfoMain">
								<div class="media mb-3">
									<i class="icon-clock serviceInfoicon"></i>
									<div class="media-body">
										<p class="serviceInfoHeading">زمان خدمت:</p>
										<p class="serviceInfoValue"><?php echo esc($servList['servDuration'], true)?></p>
									</div>
								</div>
								<div class="media mb-3">
									<i class="icon-coin-dollar serviceInfoicon"></i>
									<div class="media-body">
										<p class="serviceInfoHeading">قیمت/نفر:</p>
										<p class="serviceInfoValue"><?php echo esc($servList['price'], true)?> تومان</p>
									</div>
								</div>
								<div class="media">
									<i class="icon-users serviceInfoicon"></i>
									<div class="media-body">
										<p class="serviceInfoHeading">ظرفیت/خدمت:</p>
										<p class="serviceInfoValue"><?php echo esc($servList['servSpace'], true)?></p>
									</div>
								</div>
								<a href="#home" class="booknowBtn btn btn-dark" data-value="<?php echo esc($servList['id'], true)?>">وقت بگیرید</a>
							</div>
							
						</div><!-- /.servicesBox -->
					</div><!-- /.col-lg-4 -->
					
				<?php }?>
				
			</div>
			<!-- /row -->
		</div>
		<!-- /container -->
	</div>
	<!-- /ourServicesSection -->
	<?php if(!empty($gcategories) && !empty($galleryImages)){ ?>
	<div class="gallerySection" id="gallery">
		<div class="container">
			<div class="row">
				<div class="col-xl-8 text-center mx-auto text-center">
					<div class="galleryTitlesSection">
						<h2>نمونه خدمات ما</h2>
                        <p>ما بر اساس علایق شما لیستی از فعالیت های پیشنهادی را تهیه کرده ایم. در محبوب ترین نمونه کارهای ما بگردید! نمونه های ویژه ما به شما کمک می کنند انتخاب مناسبی برای خود پیدا کنید!</p>
					</div><!-- /.rt-section-title-wrapper- -->
				</div><!-- /.col-lg-12 -->
			</div>

			<div class="row">
				<div class="col-12">
					<ul class="filterList">
						<li data-filter="*" class="active">همه</li>
						<?php foreach ($gcategories as $gcat ){ if($gcat['count'] != 0){?>
							<li data-filter=".cg<?php echo esc($gcat['id'], true) ?>"><?php echo esc($gcat['cName'], true) ?></li>
						<?php }} ?>
					</ul>
				</div><!-- /.col-12 -->
			</div><!-- /.row -->
			<div class="row grid galleryLists">
				<?php foreach ($galleryImages as $gImage ){ ?>
				<div class="col-lg-3 col-md-6 grid-item cg<?php echo esc($gImage['catId'], true) ?>">
					<a class="d-block portfolioBox wow fade-in-bottom" href="<?php uploads('gallery/'.$gImage['imgPath']);?>" style="background-image: url(<?php uploads('gallery/'.$gImage['imgPath']);?>)">
						<div class="portfolioBoxOverlay"></div><!-- /.portfolioBoxOverlay -->
						<div class="portfolioBoxInnerContent">
							<h6><?php echo esc($gImage['imgName'], true) ?></h6>
							<p>
								<span><?php echo esc($gImage['imgDetails'], true); ?></span>
							</p>
						</div><!-- /.portfolioBoxInnerContent -->
					</a><!-- /.portfolioBox -->
				</div><!-- /.col-md-4 -->
				<?php } ?>
				
			</div><!-- /.row -->
			
		</div>
		<!-- /container -->
	</div>
	<!-- /gallerySection -->
	<?php } ?>

	<div class="contactSection" id="contactUs">
		<div class="<?php echo_if($ads['bottom']['status'], 'p-b-40') ?>">
			<?php $theme_view('includes/bottom-ad') ?>
		</div>
		<div class="contactImgMain"></div>
		<div class="container">
			<div class="row">
				<div class="col-lg-7">
					<h2>ارتباط با ما</h2>
					<p>دریغ نکنید که برای هر نوع اطلاعات آرایشی و دریافت پشتیبانی فوری با ما تماس بگیرید. ما عاشق این هستیم که از شما بشنویم.</p>
					<div class="alert alert-info" id="somethngwrng" style="display:none">خطایی رخ داده است! مجددا تلاش نمایید..</div>
					<div class="alert alert-success" id="submitedEmail" style="display:none">پیام شما با موفقیت ارسال شد ما 48 ساعت دیگر با شما تماس خواهیم گرفت.</div>
					<form id="mailmesubmit" action="<?php echo base_url(HOMEPAGE_CONTROLLER.'/mailme') ?>" class="rt-form rt-line-form">
						<div class="form-group">
							<input type="text" id="cForm-name" placeholder="نام (بدون فاصله)" name="name" class="customInputs form-control">
							<div id="error"></div>
						</div>
						<div class="form-group">
							<input type="email" id="cForm-email" placeholder="ایمیل شما" name="email" class="customInputs form-control">
							<div id="error"></div>
						</div>
						<div class="form-group">
							<textarea placeholder="پیام شما" id="cForm-message" rows="4" name="message" class="customTextarea form-control"></textarea>
							<div id="error"></div>
						</div>
						<?php if($recaptcha['status']) { ?>
						<div class="form-group text-left">
							<div class="g-recaptcha" data-sitekey="<?php echo esc($recaptcha['site_key']) ?>"></div>
						</div>
						<?php } ?>
                        <button type="submit" class="customFormButton">
							<span class="loaderBeforeC">ثبت درخواست</span>
							<div class="loaderBeforeCg p-l-40 p-r-40 p-t-5 p-b-5 d-none"><div class="dot-floating"></div></div>
						</button>
                    </form>
				</div>
			</div>
			<!-- /row -->
			
		</div>
		<!-- /container -->
	</div>
	<!-- /contactSection -->
	<div class="contactMapArea">
			<div class="container">
				<div class="row">
					<div class="col-lg-4 mx-auto col-md-6">
						<div class="contactThreeColumns">
							<div class="iconThumb">
								<img src="<?php $assets("images/con-1.png");?>" alt="box-icon" draggable="false">
							</div><!-- /.iconThumb -->
							<div class="iconboxContent">
								<h5>آدرس ما</h5>
								<p><?php echo esc($contactdetails['address'], true) ?></p>
							</div><!-- /.iconboxContent -->
						</div><!-- /.rt-single-icon-box -->
					</div><!-- /.col-lg-4 -->
					<div class="col-lg-4 mx-auto col-md-6">
						<div class="contactThreeColumns" data-wow-duration="1.5s">
							<div class="iconThumb">
								<img src="<?php $assets("images/con-2.png");?>" alt="box-icon" draggable="false">
							</div><!-- /.iconThumb -->
							<div class="iconboxContent">
								<h5>ایمیل و تلفن</h5>
								<p><?php echo esc($contactdetails['phone'], true) ?> <br>
								<?php echo esc($contactdetails['email'], true)?></p>
							</div><!-- /.iconboxContent -->
						</div><!-- /.rt-single-icon-box -->
					</div><!-- /.col-lg-4 -->
					<div class="col-lg-4 mx-auto col-md-6">
						<div class="contactThreeColumns" data-wow-duration="2s">
							<div class="iconThumb">
								<img src="<?php $assets("images/con-3.png");?>" alt="box-icon" draggable="false">
							</div><!-- /.iconThumb -->
							<div class="iconboxContent">
								<h5>ما را دنبال کنید</h5>
								<ul class="contactSocial">
									<li><a href="<?php echo esc($contactdetails['urlFb'], true) ?>"><i class="icon-facebook"></i></a></li>
									<li><a href="<?php echo esc($contactdetails['urlTwt'], true) ?>"><i class="icon-twitter"></i></a></li>
									<li><a href="<?php echo esc($contactdetails['urlIn'], true) ?>"><i class="icon-linkedin2"></i></a></li>
								</ul>
							</div><!-- /.iconboxContent -->
						</div><!-- /.rt-single-icon-box -->
					</div><!-- /.col-lg-4 -->
				</div><!-- /.row -->
			</div><!-- /.container -->
			<div class="googleMap">
				<iframe src="<?php echo esc($contactdetails['map_src'], true) ?>" width="<?php echo esc($contactdetails['map_wd'], true) ?>" height="<?php echo esc($contactdetails['map_ht'], true) ?>" frameborder="0" style="border:0;" allowfullscreen="" aria-hidden="false" tabindex="0"></iframe>
			</div>
	</div>
	<!-- /contactMapArea -->	

<?php $theme_view('includes/footer'); ?>
<?php $theme_view('includes/foot'); ?>
<script src="<?php $assets("plugins/moment/moment.min.js"); ?>"></script>
<script src="<?php $assets("plugins/datepicker/bootstrap-datetimepicker.min.js"); ?>"></script>
<script src="<?php $assets("plugins/datepicker/persian-datepicker.js"); ?>"></script>
<script src="<?php $assets("js/magnific.popup.min.js"); ?>"></script>
<?php if($stripe['status'] == 1 && $stripe['stripe_publishable_key'] && $stripe['stripe_api_key']){ ?>
<script src="https://js.stripe.com/v3/"></script>
<script>
	// Stripe Publishable Key.
	var stripe = Stripe('<?php echo $stripe['stripe_publishable_key']; ?>');
</script>
<?php } ?>
<script src="<?php $assets("js/default.js"); ?>"></script>
<?php $theme_view('includes/footEnd'); ?>