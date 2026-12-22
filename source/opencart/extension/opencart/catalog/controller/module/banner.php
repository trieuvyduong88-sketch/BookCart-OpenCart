<?php
namespace Opencart\Catalog\Controller\Extension\Opencart\Module;
/**
 * Class Banner
 *
 * @package Opencart\Catalog\Controller\Extension\Opencart\Module
 */
class Banner extends \Opencart\System\Engine\Controller {
	/**
	 * Index
	 *
	 * @param array<string, mixed> $setting array of filters
	 *
	 * @return string
	 */
	public function index(array $setting): string {
		static $module = 0;

		// Banner
		$this->load->model('design/banner');

		// Image
		$this->load->model('tool/image');

		$data['banners'] = [];

		$results = $this->model_design_banner->getBanner($setting['banner_id']);

		foreach ($results as $result) {
			if (is_file(DIR_IMAGE . html_entity_decode($result['image'], ENT_QUOTES, 'UTF-8'))) {
				$data['banners'][] = [
					'title' => $result['title'],
					'link'  => (str_starts_with($result['link'], 'index.php?route=') && !str_contains($result['link'], 'language=')) ? $result['link'] . '&language=' . $this->config->get('config_language') : $result['link'],
					'image' => $this->model_tool_image->resize(html_entity_decode($result['image'], ENT_QUOTES, 'UTF-8'), $setting['width'], $setting['height'])
				];
			}
		}

		if ($data['banners']) {
			$data['module'] = $module++;

			$data['banner_id'] = (int)$setting['banner_id'];
			$data['heading_title'] = ((int)$setting['banner_id'] === 8) ? 'Nhà xuất bản đối tác' : '';
			$data['subtitle'] = ((int)$setting['banner_id'] === 8) ? 'Các đơn vị phát hành uy tín đồng hành cùng BookCart' : '';
			$data['view_all'] = ((int)$setting['banner_id'] === 8) ? $this->url->link('product/manufacturer', 'language=' . $this->config->get('config_language')) : '';

			$data['effect'] = $setting['effect'];
			$data['controls'] = $setting['controls'];
			$data['indicators'] = $setting['indicators'];
			$data['items'] = $setting['items'];
			$data['interval'] = $setting['interval'];
			$data['width'] = $setting['width'];
			$data['height'] = $setting['height'];

			return $this->load->view('extension/opencart/module/banner', $data);
		} else {
			return '';
		}
	}
}
