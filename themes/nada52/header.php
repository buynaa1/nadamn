<style>
/* Header хуучны өнгийг хадгална */
.site-header {
  background: #fff;              /* өнгийг нь хуучин хэвээр */
  border-bottom: 1px solid #e5e7eb; /* нимгэн шугам */
}

.site-header .navbar-light .navbar-brand {
  display: flex; 
  align-items: center;
  gap: 10px; /* лого, нэр хоёрын хооронд жоохон зай */
}

.site-header .navbar-light .navbar-brand--logo img {
  height: 50px;   /* жаахан багасгаад цэгцтэй */
  width: auto;
}

.site-header .navbar-light .navbar-brand--sitename a {
  font-size: 0.85rem; 
  font-weight: 700;
  color: #var(--color-link); /* хар хэвээр үлдээнэ */
  text-decoration: none;
  padding: 0;
  margin: 0;
}

.site-header .nav-link {
  font-weight: 600;
  color: #004aad;   /* хуучны хөх өнгө */
}

.site-header .nav-link:hover {
  color: #0d6efd;   /* hover дээр арай тод хөх */
}
.lang-bar{
  margin-left:8px;
  display:flex; align-items:center;
  transform: translateY(-3px); /* эсвэл margin-top:-2px */
}
@media (min-width:768px){
  .lang-bar{ margin-left:16px; }
}
/* Гаднах “pill” маягийн бүх стилийг авч хаяна */
.lang-pill{
  display:inline-flex; align-items:center;
  padding:0; margin:0; border:0; background:transparent;
  border-radius:0; box-shadow:none; line-height:0;
}

/* Дугуй биш, тайралтгүй — зүгээр л зураг */
.icon-pill{ width:auto; height:auto; border-radius:0; overflow:visible; }

/* Зургийн хэмжээг тогтмол болгоё (жишээ: 20x14 or 24x16) */
.icon-pill img{
  width:24px; height:16px; display:block;           /* ⬆️ -1–-4px хооронд өөрчил */
}

/* Хэрэв өмнөх .lang-pill/.icon-pill-д өөр дүрэм зөрчилдвөл энэ нь давуу байхаар */
.lang-pill, .icon-pill, .icon-pill img { all: unset; }
.lang-pill{ display:inline-flex; align-items:center; line-height:0; }
.icon-pill{ display:inline-block; }
.icon-pill img{ width:24px; height:16px; display:block; }
</style>

<header class="site-header">

    <?php require 'lang-bar.php'; ?>

    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="navbar navbar-expand-md navbar-light rounded navbar-toggleable-md wb-navbar">

                    <div class="navbar-brand">
                        <!-- LOGO -->
                        <div class="navbar-brand--logo" style="display:inline-block;">
                            <a href="<?php echo site_url(); ?>">
                                <img src="<?php echo base_url(); ?>themes/nada52/images/logo.png" alt="Site Logo">
                            </a>
                        </div>

                        <!-- Website Title -->
                      <div class="navbar-brand--sitename" style="display:inline-block;">
    <a class="nada-site-title" href="<?php echo site_url(); ?>">
        ҮНДЭСНИЙ СТАТИСТИКИЙН ХОРОО
    </a>
</div>
                    </div>

                    <button class="navbar-toggler navbar-toggler-right collapsed wb-navbar-button-toggler" type="button" data-toggle="collapse" data-target="#containerNavbar" aria-controls="containerNavbar" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <!-- Start menus -->
                    <?php require 'nav-menu.php'; ?>
                    <!-- Close Menus -->
<?php
$en_url  = 'http://10.0.1.39:8087/nada/index.php/home';
$en_icon = base_url().'themes/nada52/images/icon-english.gif'; // боломжтой бол .svg/.png зөвлөе
?>
<div class="lang-bar">
  <a class="lang-pill" href="<?php echo $en_url; ?>" title="English">
    <span class="icon-pill">
      <img src="<?php echo $en_icon; ?>" alt="English" loading="lazy">
    </span>
  </a>
</div>
                </nav>
                
            </div>
            
        </div>
        
    </div>
</header>
