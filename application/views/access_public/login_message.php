<style>
  :root{
    --brand:#3b82f6;        /* үндсэн цэнхэр */
    --ink:#1f2937;          /* үндсэн текст */
    --muted:#4b5563;        /* саарал текст */
    --line:#e5e7eb;         /* хүрээний өнгө */
    --bg:#fbfcfe;           /* цайвар фон */
  }

  .auth-callout{
    position:relative;
    border:1px solid var(--line);
    background:
      radial-gradient(1200px 200px at 0% -20%, rgba(59,130,246,.06), transparent 60%),
      var(--bg);
    border-radius:16px;
    padding:22px 22px 20px 22px;
    box-shadow:0 8px 28px rgba(0,0,0,.06);
    overflow:hidden;
  }
  /* Зүүн талын акцент зурвас */
  .auth-callout::before{
    content:"";
    position:absolute;
    left:0; top:0; bottom:0;
    width:6px;
    background:linear-gradient(180deg, var(--brand), #60a5fa);
  }

  .auth-callout-header{
    display:flex;
    align-items:flex-start;
    gap:12px;
  }
  .auth-callout-icon{
    flex:0 0 auto;
    width:28px; height:28px;
    border-radius:8px;
    background:rgba(59,130,246,.12);
    display:grid; place-items:center;
  }
  .auth-callout-icon svg{
    width:16px; height:16px; fill:var(--brand);
  }

  .auth-callout h3{
    font-size:1.12rem;
    font-weight:800;
    line-height:1.35;
    margin:0;
    color:var(--ink);
  }

  /* Гарчгийн доторх цэнхэр цэгэн “чип” */
  .dotted-text{
    display:inline-block;
    border:4px dotted var(--brand);
    border-radius:12px;
    padding:8px 12px;
    background:#fff;
  }

  .auth-callout p{
    margin:10px 0 0 40px;        /* icon-оос шугам тааруулж зөрүүлэв */
    color:var(--muted);
    font-size:.98rem;
  }

  .auth-actions{
    margin-top:14px;
    display:flex; gap:10px; flex-wrap:wrap;
    padding-left:40px;           /* icon-тай мөрөнд тэгшлэх */
  }

  /* Товч – бага зэрэг том, дугуй, hover/focus сайтай */
  .auth-actions .btn{
    padding:.56rem 1rem;
    border-radius:10px;
    font-weight:700;
  }
  .auth-actions .btn-primary{
    background:var(--brand);
    border-color:var(--brand);
  }
  .auth-actions .btn-primary:hover{
    filter:brightness(.95);
  }
  .auth-actions .btn-primary:focus{
    outline:3px solid rgba(59,130,246,.35);
    outline-offset:2px;
  }

  /* Жижиг дэлгэц дээр зайг багасгах */
  @media (max-width:576px){
    .auth-callout{ padding:18px; }
    .auth-callout p{ margin-left:0; }
    .auth-actions{ padding-left:0; }
  }
</style>

<div class="auth-callout" role="region" aria-labelledby="auth-title">
  <div class="auth-callout-header">
    <div class="auth-callout-icon" aria-hidden="true">
      <!-- lock icon -->
      <svg viewBox="0 0 24 24"><path d="M12 1a5 5 0 0 0-5 5v3H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2h-1V6a5 5 0 0 0-5-5Zm3 8H9V6a3 3 0 1 1 6 0v3Z"/></svg>
    </div>
    <h3 id="auth-title">
      <span class="dotted-text">
        <?php echo t('Та анхдагч мэдээлэл ашиглахын тулд манай сайтад бүртгүүлэх хэрэгтэй'); ?>
      </span>
    </h3>
  </div>
<?php
$dest = 'catalog/'.$sid.'/get-microdata';
$loginUrl = site_url('auth/login').'?destination='.rawurlencode($dest);
?>

  <div class="auth-actions">
<a class="btn btn-primary" href="<?=$loginUrl?>"><?php echo t('login'); ?></a>
   <a class="btn btn-primary" href="<?php echo site_url('auth/register'); ?>"><?php echo t('register'); ?></a>
  </div>
</div>
