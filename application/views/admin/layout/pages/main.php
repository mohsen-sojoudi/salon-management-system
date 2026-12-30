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
                  <a href="<?php anchor_to(LAYOUT_CONTROLLER . '/pages') ?>">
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
                     <div class="card-title"> بروزرسانی عنوان، محتوا و ترتیب صفحات سایت</div>
                  </div>
				<div class="card-body">
					<div class="row">
						<div class="col-12">
                            <div class="row">
                                <div class="col-12">
                                    <div class="d-block">
                                        <span><i class="fas fa-arrows-alt mr-1"></i> با کشیدن برگه ترتیب آن ها را جابه جا کنید.</span>
                                        <a class="float-left btn btn-success" href="<?php anchor_to(LAYOUT_CONTROLLER . '/create_page') ?>"><i class="fas fa-plus mr-1"></i> ساخت برگه</a>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="mt-3 p-3 bg-primary text-light font-weight-bold rounded">
                                        <div class="cst-table-head">
                                            <div class="row">
                                                <div class="col-5">
                                                    <span>عنوان</span>
                                                </div>
                                                <div class="col-3">
                                                    <span>پیوند یکتا (Slug)</span>
                                                </div>
                                                <div class="col-2">
                                                    <span>موقیعت</span>
                                                </div>
                                                <div class="col-1">
                                                    <span>وضعیت</span>
                                                </div>
                                                <div class="col-1">
                                                    <span>عملیات</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div id="sortable-list" class="pages-area">
                                        <?php foreach($all_pages as $page) { ?>
                                            <div data-pl="<?php echo esc($page['permalink']) ?>" class="page-sortable mt-2 p-3 bg-light text-dark border rounded">
                                                <div class="cst-table-row">
                                                    <div class="row">
                                                        <div class="col-5">
                                                            <span><?php echo esc($page['title'], true) ?></span>
                                                        </div>
                                                        <div class="col-3">
                                                            <span><a href="<?php anchor_to(PAGE_CONTROLLER . '/' . $page['permalink']) ?>" target="_blank"><?php echo esc($page['permalink']) ?></a></span>
                                                        </div>
                                                        <div class="col-2">
                                                            <span class="badge badge-info"><?php echo ($page['position'] == 1 ? 'هدر' : ($page['position'] == 2 ? 'فوتر' : 'هر دو')) ?></span>
                                                        </div>
                                                        <div class="col-1">
                                                            <span>
                                                                <?php if($page['status']) { ?>
                                                                    <span class="badge badge-success">فعال</span>
                                                                <?php } else { ?>
                                                                    <span class="badge badge-danger">غیرفعال</span>
                                                                <?php } ?>
                                                            </span>
                                                        </div>
                                                        <div class="col-1">
                                                            <span><a href="<?php anchor_to(LAYOUT_CONTROLLER . '/edit_page/' . $page['permalink']) ?>" class="badge badge-success"><i class="fas fa-edit mr-1"></i> ویرایش</a></span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        <?php } ?>
                                    </div>
                                </div>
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