<footer>
	<div class="container">
		<div class="row">
			<div class="col-lg-6">
				<div class="copyrightText">کپی رایت © <?php echo date('Y') ?>. تمامی حقوق محفوظ است <a href="<?php echo base_url() ?>"><?php echo esc($general['title']) ?></a></div>
			</div>
			<div class="col-lg-6">
				<div class="footerNav">
					<?php foreach($pages as $page) { if($page['status'] && $page['position'] >= 1) { ?>
						<a href="<?php anchor_to('page/' . $page['permalink']) ?>"><?php echo esc($page['title'], true) ?></a>
					<?php } } ?>
					<a href="<?php echo base_url('#contactUs'); ?>">تماس با ما</a>
				</div>
			</div>
		</div>
	</div>
</footer>