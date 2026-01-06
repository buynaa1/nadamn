<style>
.dataset-type {
    border: 1px solid #ced4da;
    padding: 3px 6px;
    /*margin-bottom: 5px;*/
    color: #6c757d;
    font-size: 10px;
    text-transform: uppercase;
    font-weight:normal;
}
.survey-row .survey-stats span{
    font-size:12px;
}

h5{
    font-weight:bold!important;
}

.popular-studies .row{font-size:14px;}
/* Card */
.repo-grid .card{
  display:flex;                 /* дотроо сунгаж дүүргэнэ */
  flex-direction:column;
  background:#fff;
  border:1px solid #e9ecef;
  border-radius:16px;
  overflow:hidden;
  transition:transform .12s, box-shadow .12s;
}
.repo-grid .card:hover{
  transform:translateY(-2px);
  box-shadow:0 10px 24px rgba(0,0,0,.06);
}

/* --- IMAGE WRAP: арай өндөр + бага паддинг = илүү дүүрэн --- */
.repo-thumb-wrap{
  position:relative;
  width:100%;
  height:180px;                 /* 160px -> 180px (илүү дүүрэн) */
  padding:12px;                 /* 16px -> 12px (дотоод хоосон зай багасгана) */
  background:#f8f9fa;
  overflow:hidden;
  border-bottom:1px solid #eef0f2;
  flex:0 0 auto;
}

/* Лого бүтнээрээ үлдэнэ (contain) */
.repo-thumb-wrap img{
  position:absolute;
  inset:12px;                   /* паддингтай тэнцүү */
  width:calc(100% - 24px);
  height:calc(100% - 24px);
  object-fit:contain;
  object-position:center;
  display:block;
  transition:transform .22s ease;
}
.repo-grid .card:hover .repo-thumb-wrap img{ transform:scale(1.01); }

/* --- BODY: дүүрэн мэдрэмж өгөх flex зохион байгуулалт --- */
.repo-body{
  padding:14px 14px 16px;
  display:flex;
  flex-direction:column;
  flex:1 1 auto;                /* биеийн хэсэг сунана */
}
.repo-code{
  display:inline-block;
  border:1px solid #e9ecef;
  border-radius:999px;
  font-size:.75rem;
  font-weight:700;
  padding:3px 8px;
  margin-bottom:.35rem;
  background:#fff;
}

/* Гарчгийг 2 мөрөөр таслаад илүү томруулъя */
.repo-title{
  font-weight:700;
  font-size:1rem;               /* .95rem -> 1rem */
  line-height:1.25;
  margin-bottom:.35rem;
  display:-webkit-box;
  -webkit-line-clamp:2;         /* 2 мөрөөр таслана */
  -webkit-box-orient:vertical;
  overflow:hidden;
  min-height:2.5em;             /* мөрийн өндрөөс хамаарч тогтворжуулна */
}

.repo-meta{
  color:#6c757d;
  font-size:.85rem;
  margin-top:auto;              /* доод тал руу наана */
}

/* Мөр хоорондын зай (Bootstrap 4 бол энэ ажиллана) */
.repo-grid .row{ row-gap:18px; }
</style>
<?php
$this->template->add_variable("body_class","container-fluid-full");
//get stats
$survey_count=$this->stats_model->get_survey_count();
$variable_count=$this->stats_model->get_variable_count();
$citation_count=$this->stats_model->get_citation_count();

$counts=$this->stats_model->get_counts_by_type();
$repos=$this->repository_model->list_all();

//get top popular surveys
$popular_surveys=$this->stats_model->get_popular_surveys(5);

//get top n recent acquisitions
$latest_surveys=$this->stats_model->get_latest_surveys(10);	

$this->title='Home';

$data_types=array(
    'survey'=>'Микро мэдээллийн сан',
    'table'=>'Tables',
    'document'=>'Documents',
    'script'=>'Scripts',
    'geospatial'=>'Geospatial',
    'video'=>'Videos',
    'image'=>'Images',
    'timeseries'=>'Timeseries'
);

?>


<div class="text-center  wb-library-search mb-2 py-2 pt-3">
    <div class="home-page-search-container">
        <h1 class="wb-library-search-title pt-5 pb-3"><?php echo $this->config->item("website_title"); ?></h1>
        <div class="sub-text mt-3 mb-0"><strong><?php echo $survey_count; ?></strong> Өгөгдлөөс хайх</div>

        <div class="row justify-content-center">
            <div class="col-10 col-md-8 ">
                <form class="wb-search" method="get" action="<?php echo site_url('catalog'); ?>">
                    <div class="row no-gutters align-items-center wb-controls-wrapper">

                        <!--end of col-->
                        <div class="col">
                            <input type="hidden" name="sort_by" value="rank">
                            <input type="hidden" name="sort_order" value="desc">
                            <input class="form-control form-control-lg form-control-borderless" type="search" placeholder="Мэдээлэл оруулах..." name="sk">
                        </div>
                        <!--end of col-->
                        <div class="col-auto">
                            <button class="btn btn-lg btn-primary" type="submit">хайх</button>
                        </div>
                        <!--end of col-->

                    </div>
                </form>

                <div class="wb-library-search--browse my-3">
                    <!-- <a href="<?php echo site_url('catalog'); ?>"><i class="fa fa-list"></i> Каталоги үзэх </a> -->
                </div>

                <div>
                </div>
            </div>
            <!--end of col-->
        </div>
    </div>
</div>
<?php
// $repos = $this->repository_model->list_all();  // та аль хэдийн авсан

// thumbnail-г зөв угсрах жижиг туслах:
function repo_thumb_url(array $r): string {
    $raw = trim($r['thumbnail'] ?? '');
    if ($raw==='') return base_url('files/icon-blank.png'); // таны placeholder
    // бүрэн URL эсэх
    if (preg_match('#^https?://#i',$raw)) return $raw;
    // харьцангуй бол base_url-аар
    $rel = ltrim($raw,'/');                      // files/images/gbv.jpg
    $url = base_url($rel);                       // http://10.0.1.39:8087/nada/files/images/gbv.jpg
    // файл үнэхээр байгаа эсэхийг шалгаад байхгүй бол placeholder
    return is_file(FCPATH.$rel) ? $url : base_url('files/icon-blank.png');
}
?>




<div class="container mt-4 repo-grid">
  <h3 class="mb-3">Тооллого, Судалгаа</h3>
  <div class="row g-4">
    <?php foreach ($repos as $code => $r): 
          $code   = is_string($code) ? $code : ($r['repositoryid'] ?? '');
    $title  = htmlspecialchars($r['title'] ?? $code);
    // БУРУУ: $url = site_url('/'.rawurlencode($code));
    // ЗӨВ:
$url = site_url('collections/' . rawurlencode($code));

   ?>
  <div class="col-6 col-md-4 col-lg-3 mb-3">
    <a href="<?= $url ?>" style="text-decoration:none;color:inherit">
      <div class="card h-100">
        <!-- thumbnail-аа найдвартай руу нь -->
        <div class="repo-thumb-wrap">
            <img class="repo-thumb" src="<?php echo base_url().$r['thumbnail']?>" alt="<?= $title ?>"/>
        </div>
        <div class="repo-body">
          <span class="repo-code"><?= htmlspecialchars($code) ?></span>
          <div class="repo-title"><?= $title ?></div>
          <div class="repo-meta">Мэдээлэл харах →</div>
        </div>
      </div>
    </a>
  </div>
<?php endforeach; ?>
  </div>
</div>

<?php /*
//text intro block
<div class="container">
    <div class="text-center  py-3" >
        <p class="text-dark" style="font-size:16px;">NADA is an open-source application ...</p>
    </div>
</div>
*/ ?>

<?php /*
<div class="container-fluid wb-features-list mb-5">
    <div class="container container-2">
        <div class="row justify-content-md-center">
            <div class="col-4">
                <div class="card wb-card--solid text-center wb-features-item">
                    <a href="<?php echo site_url('catalog');?>">
                        <div class="icon-x">
                            <i class="fas fa-search"></i>
                        </div>
                        <h5>Browse Catalog</h5>
                    </a>
                </div>
            </div>


            <div class="col-4">
                <div class="card wb-card--solid text-center wb-features-item">
                    <a href="<?php echo base_url();?>api-documentation/catalog">
                        <div class="icon-x">
                            <i class="fas fa-cog"></i>
                        </div>
                        <h5>API</h5>
                    </a>
                </div>
            </div>

        
            <div class="col-4">
                <div class="card wb-card--solid text-center wb-features-item">
                    <a href="https://github.com/ihsn/nada" target="_blank">
                        <div class="icon-x">
                        <i class="fas fa-download"></i>
                        </div>
                        <h5>Download NADA</h5>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>

*/?>

<div class="container">
<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-9 col-lg-9">
        <div class="ui-tabs wb-tab-heading pt-4 pb-2 pr-4 pl-4 mb-4">

            <?php
            //list of repos
 $repos = isset($repos) ? $repos : [];
            $this->load->view("static/recent_studies_list",array('rows'=>$latest_surveys));
            ?>

        </div>
    </div>
    
    <div class="col-xs-12 col-sm-12 col-md-3 col-lg-3">
        <!-- *****  Stats ***** -->
        <?php if (is_array($counts)):?>
        <div class="wb-box-sidebar wb-tab-heading pt-3 pb-3 pr-4 pl-4 text-center mb-3">

           <p><strong> <?php $dt = new DateTime('now', new DateTimeZone('Asia/Ulaanbaatar'));
if (class_exists('IntlDateFormatter')) {
   
      $fmt = new IntlDateFormatter(
        'mn_MN',
        IntlDateFormatter::NONE,
        IntlDateFormatter::NONE,
        'Asia/Ulaanbaatar',
        IntlDateFormatter::GREGORIAN,
        "y 'оны' M'-р сарын' d'-ны байдлаар'"
      );
      echo $fmt->format($dt);
    } else {

      echo $dt->format('Y') . ' оны ' . $dt->format('n') . '-р сарын ' . $dt->format('j') . '-ны байдлаар';
    }
    ?>
  </strong><br>
  каталогт дараах мэдээлэл байна
</p>
            <?php foreach($counts as $data_type=>$count):?>
                <?php if($count>0):?>
                    <h3 class="mb-0"><?php echo number_format($count);?></h3>
                    <p><a href="<?php echo site_url('catalog/?tab_type='.$data_type);?>"><?php echo isset($data_types[$data_type]) ? $data_types[$data_type] : $data_type;?></a></p>
                <?php endif;?>
            <?php endforeach;?>
            
            <a class="btn btn-primary btn-block" href="<?php echo site_url('catalog/central');?>" title="">Каталоги үзэх</a>
        </div>
        
        <?php endif;?>
        <?php if (isset($popular_surveys) && is_array($popular_surveys) && count($popular_surveys)>0):?>
            <!-- **** popular studies **** -->
            <div class="wb-box-sidebar popular-studies wb-tab-heading pt-3 pb-3 pr-4 pl-4">
                <h5 class="pb-3">Хандалт ихтэй судалгаанууд</h5>
                <?php foreach($popular_surveys as $survey): ?>
                    <div class="study-row mb-3 pb-3 border-bottom" data-url="<?php echo site_url();?>/catalog/<?php echo $survey['id'];?>">
                        <div class="row">
                            <div class="col-12 row-body">
                                    <span class="sub-title">
                                        <a href="<?php echo site_url();?>/catalog/<?php echo $survey['id'];?>" title="<?php echo $survey['title'];?>">
                                            <?php echo $survey['title'];?>
                                        </a>
                                    </span>
                                <br><span><?php echo $survey['nation'];?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach;?>
            </div>
        <?php endif;?>
    </div>
</div>
</div>