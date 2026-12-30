<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Layout extends CI_Controller {
	private $page_data;
    private $admin_data;

	public function __construct() {
        parent::__construct();

        // Load Admin Model
		$this->load->database();
        $this->load->model('AdminModel');

		$this->page_data            = $this->MainModel->pageData();
        $this->page_data['update']  = $this->MainModel->updates_settings();
        $this->admin_data           = $this->AdminModel->adminDetails(); // Retrieve details of the Admin user, If logged in.
        
        // Redirect to Login if not logged in.
        if(!$this->admin_data) {
            redirect(base_url(AUTH_CONTROLLER . '/login?redirect='.urlencode(current_url())));
        }
	}
    public function index() {
        redirect(base_url(LAYOUT_CONTROLLER . '/pages'));
    }
    
    // Used to update Google / Facebook Keys settings.
    public function social_keys() {
        $this->page_data['social_keys'] = $this->MainModel->social_keys();

        $data = array(
            'page_data' => $this->page_data,
            'page_title' => 'کلید ورود صفحات اجتماعی',
            'user'      => $this->admin_data
        );

        if($this->input->post('submit') && !$data['user']['disabled']) {
            $g_public = $this->security->xss_clean($this->input->post('google-public'));
            $g_secret = $this->security->xss_clean($this->input->post('google-secret'));
            $f_public = $this->security->xss_clean($this->input->post('facebook-public'));
            $f_secret = $this->security->xss_clean($this->input->post('facebook-secret'));

            $to_update = array();
            if($g_public) $to_update['google_public'] = trim($g_public);
            else
            $to_update['google_public'] = NULL;
            if($g_secret) $to_update['google_secret'] = trim($g_secret);
            else
            $to_update['google_secret'] = NULL;
            if($f_public) $to_update['facebook_public'] = trim($f_public);
            else
            $to_update['facebook_public'] = NULL;
            if($f_secret) $to_update['facebook_secret'] = trim($f_secret);
            else
            $to_update['facebook_secret'] = NULL;

            $this->load->model('Settings/SocialKeysModel');
            if(count($to_update) > 0)
                $this->SocialKeysModel->set($to_update);

            $data['page_data']['social_keys'] = $this->SocialKeysModel->get();
            $data['alert'] = array(
                'type' => 'alert alert-success',
                'msg'  => 'کلید ورود صفحات مجازی با موفقیت بروز شد.'
            );
            
        }

        $this->load->view('admin/layout/social_keys', $data);
    }

    // Used to Update analytics settings.
    public function analytics() {
        $data = array(
            'page_data' => $this->page_data,
            'page_title' => 'آنالیز',
            'user' => $this->admin_data,
        );

        if($this->input->post('submit') && !$data['user']['disabled']) {
            $analytics = $this->security->xss_clean($this->input->post('site-analytics'));

            $this->load->model('Settings/AnalyticsModel');
            
            $this->AnalyticsModel->set(array(
                'code' => htmlentities($analytics),
            ));

            $data['page_data']['analytics'] = $this->AnalyticsModel->get();
            $data['alert'] = array(
                'type' => 'alert alert-success',
                'msg' => 'کد آنالیز با موفقیت بروز شد.'
            );
        }

        $this->load->view('admin/layout/analytics', $data);
    }

    // Used to Update recaptcha settings.
    public function recaptcha() {
        $data = array(
            'page_data' => $this->page_data,
            'page_title' => 'کپچا(ضد اسپم)',
            'user' => $this->admin_data,
        );

        if($this->input->post('submit') && !$data['user']['disabled']) {
            $site   = $this->security->xss_clean($this->input->post('site-key'));
            $secret = $this->security->xss_clean($this->input->post('secret-key'));
            $status = $this->security->xss_clean($this->input->post('site-status'));

            $this->load->model('Settings/RecaptchaModel');
            
            $rules = array();
            if($status) {
                $rules = array(
                    array(
                        'field' => 'site-key',
                        'label' => 'کلید سایت',
                        'rules' => 'required'
                    ),
                    array(
                        'field' => 'secret-key',
                        'label' => 'کلید مخفی',
                        'rules' => 'required'
                    ),
                );
            }

            $this->form_validation->set_rules($rules);
            $validation = (count($rules) > 0) ? $this->form_validation->run() : true;
            if($validation) {
                $to_update = array(
                    'status' 		=> ($status) ? true 	: false,
                    'site_key' 		=> ($site)   ? $site 	: '',
                    'secret_key' 	=> ($secret) ? $secret 	: ''
                );
                $this->RecaptchaModel->set($to_update);

                $data['page_data']['recaptcha'] = $this->RecaptchaModel->get();
                $data['alert'] = array(
                    'type' => 'alert alert-success',
                    'msg' => 'تنظیمات کپچا با موفقیت بروز شد'
                );
            }
        }

        $this->load->view('admin/layout/recaptcha', $data);
    }

    // Used to Update analytics settings.
    public function email() {
        $this->page_data['email'] = $this->MainModel->smtp_settings();
        $data = array(
            'page_data' => $this->page_data,
            'page_title' => 'تنظیمات ایمیل',
            'user' => $this->admin_data,

            'load_scripts' => array(
                'js/includes/email_settings.js'
            )
        );

        if($this->input->post('submit') && !$data['user']['disabled']) {
            $email      = $this->security->xss_clean($this->input->post('site-smtp-email'));
            $status     = $this->input->post('site-smtp-status');
            $host       = $this->security->xss_clean($this->input->post('site-smtp-host'));
            $port       = $this->security->xss_clean($this->input->post('site-smtp-port'));
            $username   = $this->security->xss_clean($this->input->post('site-smtp-username'));
            $password   = $this->security->xss_clean($this->input->post('site-smtp-password'));

            $rules = array();
            if($status) {
                $rules = array(
                    array(
                        'field' => 'site-smtp-host',
                        'label' => 'هاست',
                        'rules' => 'required'
                    ),
                    array(
                        'field' => 'site-smtp-port',
                        'label' => 'پورت',
                        'rules' => 'required|numeric'
                    ),
                    array(
                        'field' => 'site-smtp-username',
                        'label' => 'نام کاربری',
                        'rules' => 'required'
                    ),
                    array(
                        'field' => 'site-smtp-password',
                        'label' => 'رمز عبور',
                        'rules' => 'required'
                    )
                );
            }

            array_push($rules, array(
                'field' => 'site-smtp-email',
                'label' => 'ایمیل',
                'rules' => 'required|valid_email',
            ));

            $this->form_validation->set_rules($rules);
            $validation = $this->form_validation->run();

            if($validation) {
                $to_update = array(
                    'email' => strtolower($email)
                );

                if($status) {
                    $to_update['status']   = true;
                    $to_update['host']     = strtolower($host);
                    $to_update['port']     = $port;
                    $to_update['username'] = $username;
                    $to_update['password'] = $password;
                }
                else{
                    $to_update['status']   = false;
                    $to_update['host']     = NULL;
                    $to_update['port']     = NULL;
                    $to_update['username'] = NULL;
                    $to_update['password'] = NULL;
                }

                $this->load->model('Settings/SmtpModel');
                $this->SmtpModel->set($to_update);
                $data['page_data']['email'] = $this->SmtpModel->get();
                $data['alert'] = array(
                    'type' => 'alert alert-success',
                    'msg' => 'تنظیمات ایمیل با موفقیت بروز شد'
                );
            } else {
                $data['alert'] = array(
                    'type' => 'alert alert-danger',
                    'msg' => 'لطفا خطاهای زیر را برطرف نمایید.'
                );
            }
        }

        $this->load->view('admin/layout/email', $data);
    }

    // Used to update Meta Tags.
    public function meta_tags() {
        $data = array(
            'page_data' => $this->page_data,
            'page_title' => 'متاتگ ها',
            'user' => $this->admin_data,
        );

        if($this->input->post('submit') && !$data['user']['disabled']) {
            
			$tags = $this->input->post('site-meta-tags');
			$re = '<meta\s*name=[\'"][^\']+[\'"]\s*content=[\'"][^\']*[\'"]\s*\/?>';
			
			$new_tags = [];
			if($tags){
				preg_match_all($re, $tags, $matches);
				foreach($matches as $tag){
					if(!empty($tag) && $tag[0] != '')
						array_push($new_tags, '<' . $tag[0] . '>');
				}
				$new_tags = join('', $new_tags);
			
				if($new_tags){
					$this->load->model('Settings/MetaModel');
					
					$this->MetaModel->set(array(
						'meta_tags' => $new_tags,
					));

					$data['page_data']['meta_tags'] = $this->MetaModel->get();
					$data['alert'] = array(
						'type' => 'alert alert-success',
						'msg' => 'متاتگ ها با موفقیت بروز شد'
					);
				}
				else{
					$data['alert'] = array(
						'type' => 'alert alert-danger',
						'msg' => 'لطفا متاتگ (نام و محتوا) را وارد نمایید'
					);
				}
			}
			else{
				$this->load->model('Settings/MetaModel');
				
				$this->MetaModel->set(array(
					'meta_tags' => $tags,
				));

				$data['page_data']['meta_tags'] = $this->MetaModel->get();
				$data['alert'] = array(
					'type' => 'alert alert-success',
					'msg' => 'متاتگ ها با موفقیت بروز شد'
				);
			}
        }

        $this->load->view('admin/layout/meta_tags', $data);
    }

    // Used to update Ads settings
    public function ads() {
        $data = array(
            'page_data' => $this->page_data,
            'page_title' => 'تنظیمات تبلیغات',
            'user' => $this->admin_data
        );

        if($this->input->post('submit') && !$data['user']['disabled']) {
            // Fetch the Statuses of Ad settings.

            $top_status     = $this->input->post('site-top-ad-status');
            $bottom_status  = $this->input->post('site-bottom-ad-status');

            // Top Ad Code is required if Status is enabled.
            if($top_status)
                $this->form_validation->set_rules('site-top-ad-code', 'کد تبلیغات بالای سایت', 'required');

            // Bottom Ad Code is required if Status is enabled.
            if($bottom_status)
                $this->form_validation->set_rules('site-bottom-ad-code', 'کد تبلیغات پایین سایت', 'required');

            
            // Fetch Ad codes
            $top_code       = $this->security->xss_clean($this->input->post('site-top-ad-code'));
            $bottom_code    = $this->security->xss_clean($this->input->post('site-bottom-ad-code'));
			
			
			$urlReg = '/((https?|ftp):\/\/)?([a-z0-9+!*(),;?&=.-]+(:[a-z0-9+!*(),;?&=.-]+)?@)?([a-z0-9\-\.]*)\.(([a-z]{2,4})|([0-9]{1,3}\.([0-9]{1,3})\.([0-9]{1,3})))(:[0-9]{2,5})?(\/([a-z0-9+%-]\.?)+)*\/?(\?[a-z+&$_.-][a-z0-9;:@&%=+\.-]*)?(#[a-z_.-][a-z0-9+$%_.-]*)?/i';
			preg_match_all($urlReg, $top_code, $top_codeul);
			preg_match_all($urlReg, $bottom_code, $bottom_codeul);
			
			if(!$top_codeul[0] && $top_status){
				$data['alert'] = array(
                    'type'  => 'alert alert-danger',
                    'msg'   => 'تبلیغات بالای سایت (عکس( مسیر نیست.'
                );
            }
			elseif(!$bottom_codeul[0] && $bottom_status){
				$data['alert'] = array(
                    'type'  => 'alert alert-danger',
                    'msg'   => 'تبلیغات پایین سایت(عکس) مسیر نیست.'
                );
            }
			elseif($top_codeul[0] && $top_status || $bottom_codeul[0] && $bottom_status){

				// $to_update fields, True or False based on statuses
				$to_update = array(
					'top_ad_status'     => ($top_status) 	? true : false,
					'bottom_ad_status'  => ($bottom_status) ? true : false
				);
			
                // If they exist, then convert to htmlentities and add ad codes into $to_update.
				$to_update['top_ad']    = $top_codeul[0][0];
				$to_update['bottom_ad'] = $bottom_codeul[0][0];
				
				// Load Ads Model
				$this->load->model('Settings/AdsModel');

				if($this->form_validation->run()) {
					$this->AdsModel->set($to_update);

					$data['alert'] = array(
						'type'  => 'alert alert-success',
						'msg'   => 'تنظیمات تبلیغات باموفقیت بروز شد.'
					);
				} else if(!$top_status && !$bottom_status) {
					$this->AdsModel->set($to_update);

					$data['alert'] = array(
						'type'  => 'alert alert-success',
						'msg'   => 'تنطیمات تبلیغات باموفقیت بروز شد.'
					);
				}

				// Refresh Ads settings.
				$data['page_data']['ads'] = $this->AdsModel->get();    
			}
			elseif(!$top_status || !$bottom_status){

				// $to_update fields, True or False based on statuses
				$to_update = array(
					'top_ad_status'     => ($top_status) 	? true : false,
					'bottom_ad_status'  => ($bottom_status) ? true : false
				);
			
				// Load Ads Model
				$this->load->model('Settings/AdsModel');
                $this->AdsModel->set($to_update);

                $data['alert'] = array(
                    'type'  => 'alert alert-success',
                    'msg'   => 'تنطیمات تبلیغات باموفقیت بروز شد.'
                );

				// Refresh Ads settings.
				$data['page_data']['ads'] = $this->AdsModel->get();    
			}
        }

        $this->load->view('admin/layout/ads', $data);
    }

    // Function responsible for changing Page Settings.
    public function pages() {
        $this->load->model('Settings/PageModel');

        $data = array(
            'page_data'     => $this->page_data,
            'page_title'    => 'تنظیمات برگه ها',
            'user'          => $this->admin_data,
            'all_pages'     => $this->PageModel->get(),

            'load_scripts'  => array(
                'js/includes/sortables.min.js',
                'js/includes/sortable_list.js'
            )
        );

        $this->load->view('admin/layout/pages/main', $data);
    }

    // Responsible for editing a specific page.
    public function edit_page($permalink = null) {
        $this->load->model('Settings/PageModel');
        if($permalink && $page = $this->PageModel->get_page($permalink)) {
            $data = array(
                'page_data'     => $this->page_data,
                'page_title'    => 'ویرایش ' . html_entity_decode($page['title']),
                'user'          => $this->admin_data,
                'page'          => $page
            );

            if($this->input->post('submit') && !$data['user']['disabled']) {
                $title      = $this->security->xss_clean($this->input->post('page-title'));
                $content    = $this->security->xss_clean($this->input->post('page-content'));
                $permalink  = $this->security->xss_clean($this->input->post('page-permalink'));
                $position   = $this->input->post('page-position');
                $status     = $this->input->post('page-status');
                
                $rules = array(
                    array(
                        'field'     => 'page-title',
                        'label'     => 'عنوان',
                        'rules'     => 'required'
                    ),
                    array(
                        'field'     => 'page-content',
                        'label'     => 'متن نوشته',
                        'rules'     => 'required'
                    ),
                    array(
                        'field'     => 'page-position',
                        'label'     => 'موقعیت',
                        'rules'     => 'required|in_list[1,2,3]'
                    )
                );

                if($permalink != $page['permalink']) {
                    $this->load->database();
                    array_push($rules, array(
                        'field'     => 'page-permalink',
                        'label'     => 'پیوند یکتا',
                        'rules'     => 'required|is_unique[pages.permalink]|alpha_dash',
                        'errors'    => array(
                            'is_unique' => 'این پیوند یکتا هم اکنون موجود است',
                            'alpha_dash' => 'لطفا فقط از کاراتر - خط تیر و خط پایین استفاده نمایید.'
                        )
                    ));
                }

                $this->form_validation->set_rules($rules);
                $validation = $this->form_validation->run();

                if($validation) {
                    $to_update = array(
                        'title' => htmlentities($title),
                        'content' => htmlentities($content),
                        'permalink' => strtolower($permalink),
                        'position'  => $position,
                        'status' => $status ? true : false
                    );

                    $this->PageModel->set_page($page['permalink'], $to_update);

                    $this->session->set_flashdata('alert', array(
                        'type' => 'alert alert-success',
                        'msg'  => 'برگه با موفقیت بروز شد.'
                    ));

                    redirect(LAYOUT_CONTROLLER . '/edit_page/' . $to_update['permalink']);
                }
            }

            $this->load->view('admin/layout/pages/edit_page', $data);
        } else
            redirect(base_url(LAYOUT_CONTROLLER . '/pages'));
    }

    // Function responsible for Creating Page.
    public function create_page() {
        $data = array(
            'page_data'     => $this->page_data,
            'page_title'    => 'ساخت برگه جدید',
            'user'          => $this->admin_data
        );

        if($this->input->post('submit') && !$data['user']['disabled']) {
            $title      = $this->security->xss_clean($this->input->post('page-title'));
            $content    = $this->security->xss_clean($this->input->post('page-content'));
            $permalink  = $this->security->xss_clean($this->input->post('page-permalink'));
            $position   = $this->input->post('page-position');

            $this->load->database();
            $rules = array(
                array(
                    'field'     => 'page-title',
                    'label'     => 'عنوان',
                    'rules'     => 'required'
                ),
                array(
                    'field'     => 'page-content',
                    'label'     => 'متن نوشته',
                    'rules'     => 'required'
                ),
                array(
                    'field'     => 'page-position',
                    'label'     => 'موقعیت',
                    'rules'     => 'required|in_list[1,2,3]'
                )
            );

            if($permalink) {
                array_push($rules, array(
                    'field'     => 'page-permalink',
                    'label'     => 'پیوند یکتا',
                    'rules'     => 'required|is_unique[pages.permalink]|alpha_dash',
                    'errors'    => array(
                            'is_unique' => 'این پیوند یکتا هم اکنون موجود است',
                            'alpha_dash' => 'لطفا فقط از کاراتر - خط تیر و خط پایین استفاده نمایید.'
                    )
                ));
            } else {
                $permalink = securePermalink($title);
            }

            $this->form_validation->set_rules($rules);
            $validation = $this->form_validation->run();

            if($validation) {
                $this->load->model('Settings/PageModel');

                $order = $this->PageModel->get_new_page_order();

                $new_page = array(
                    'title'         => htmlentities($title),
                    'content'       => htmlentities($content),
                    'permalink'     => strtolower($permalink),
                    'position'      => $position,
                    'status'        => true,
                    'page_order'    => $order
                );

                $this->PageModel->create_page($new_page);

                $this->session->set_flashdata('alert', array(
                    'type' => 'alert alert-success',
                    'msg'  => 'برگه جدید با موفقیت ایجاد شد.'
                ));

                redirect(base_url(LAYOUT_CONTROLLER . '/edit_page/' . strtolower($permalink)));
            }
        }

        $this->load->view('admin/layout/pages/create_page', $data);
    }

    // Used as the Confirmation for deleting a page.
    public function delete_page($permalink = null, $confirm = false) {
        $this->load->model('Settings/PageModel');
        if($permalink && $page = $this->PageModel->get_page($permalink)) {
            $data = array(
                'page_data'     => $this->page_data,
                'page_title'    => 'حذف ' . html_entity_decode($page['title']),
                'user'          => $this->admin_data,
                'page'          => $page,
            );

            if($confirm && !$data['user']['disabled']) {
                $this->PageModel->delete_page($permalink);
                redirect(base_url(LAYOUT_CONTROLLER . '/pages'));
            }

            $this->load->view('admin/layout/pages/delete_page.php', $data);
        } else
            redirect(base_url(LAYOUT_CONTROLLER . '/pages'));
    }

    // AJAX Route for Updating Page Order.
    public function update_page_order() {
        $data = $this->input->post('order');

        if($data && $this->input->post('ref')) {
            $this->load->model('Settings/PageModel');
            $res = $this->PageModel->set_order(json_decode($data, true));

            if($res) {
                echo json_encode(array(
                    'success' => true
                ));
                return true;
            }
        }

        echo json_encode(array(
            'success' => false
        ));

        return false;
    }
	
	 public function comment_settings() {
        $this->page_data['comment_settings'] = $this->MainModel->comment_settings();
        $data = array(
            'page_data' => $this->page_data,
            'page_title' => 'تنظیمات دیدگاه',
            'user' => $this->admin_data,

            'load_scripts' => array(
                'js/includes/comment_settings.js'
            )
        );

        if($this->input->post('submit') && !$data['user']['disabled']) {
			
            $activePlugin     = $this->security->xss_clean($this->input->post('active-plugin'));
            $facebookAppId    = $this->security->xss_clean($this->input->post('facebook-app-id'));
            $disqusShortName  = $this->security->xss_clean($this->input->post('disqus-short-name'));

			$data['page_data']['comment_settings']['active_plugin'] = $activePlugin;
			$data['page_data']['comment_settings']['facebook_app_id'] = $facebookAppId;
			$data['page_data']['comment_settings']['disqus_short_name'] = $disqusShortName;

            $rules = array();
			
            if($activePlugin == 1) {
				
                $rules = array(
                    array(
                        'field' => 'facebook-app-id',
                        'label' => 'کد اپلیکیشن فیس بوک',
                        'rules' => 'required'
                    )
                );
            }
			else if($activePlugin == 2) {
				
                $rules = array(
                    array(
                        'field' => 'disqus-short-name',
                        'label' => 'نام کوتاه دیسکوس',
                        'rules' => 'required'
                    )
                );
            }

            $this->form_validation->set_rules($rules);
            $validation = $this->form_validation->run();

            if($validation) {
                $toUpdate = array(
                    'active_plugin' => $activePlugin
                );

                if($activePlugin == 1) {
                    $toUpdate['facebook_app_id'] = $facebookAppId;
                }
                else {
                    $toUpdate['disqus_short_name'] = $disqusShortName;
                }

                $this->load->model('Settings/CommentSettingsModel');
                $this->CommentSettingsModel->set($toUpdate);
                $data['page_data']['comment_settings'] = $this->CommentSettingsModel->get();
                $data['alert'] = array(
                    'type' => 'alert alert-success',
                    'msg' => 'تنظیمات دیدگاه با موفقیت بروز شد'
                );
            }
			else {
                $data['alert'] = array(
                    'type' => 'alert alert-danger',
                    'msg' => 'لطفا خطاهای زیر را برطرف نمایید.'
                );
            }
        }

        $this->load->view('admin/layout/comment_settings', $data);
    }
}
