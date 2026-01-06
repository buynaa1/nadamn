
<?php
class Collections extends MY_Controller {

    public function __construct()
    {
        parent::__construct($skip_auth = TRUE);

        $this->template->set_template('default');

        // Alias өгье, ингэснээр $this->repository_model гэж дуудна
        $this->load->model('Repository_model', 'repository_model');
        $this->load->model('repository_sections_model');
        $this->load->library('Tokens');
        $this->load->helper('url');

        $this->lang->load('general');
        $this->lang->load('catalog_search');
    }

    public function index($repositoryid = 'central')
    {
        // CENTRAL бол: жагсаалтаа үзүүлнэ
        if ($repositoryid === 'central') {
            $collections = $this->repository_model->get_repositories(TRUE, FALSE);

            $sections = [];
            foreach ($collections as $collection) {
                $sections[$collection['section']] = $collection['section_title'];
            }

            $data = [
                'sections'         => $sections,
                'rows'             => $collections,
                'show_unpublished' => FALSE,
            ];

            $additional = $this->load->view('repositories/index_public', $data, TRUE);

            $repo = [
                'repositoryid' => 'central',
                'title'        => t('central_data_catalog'),
            ];

            $content = $this->load->view(
                'catalog_search/about_collection',
                ['row' => (object)$repo, 'additional' => $additional],
                TRUE
            );

            $this->template->write('title', $repo['title'], TRUE);
            $this->template->write('content', $content, TRUE);
            $this->template->render();
            return;
        }

        // CENTRAL биш бол: шууд каталоги руу
        redirect(site_url('catalog/' . $repositoryid), 'location', 302);
        return;
    }
}
    


