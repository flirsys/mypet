<?php
  $searchQueryVal = \core\Security::escape($old_query ?? $old_name ?? $_POST['name'] ?? '');
  $searchBackParam = isset($_GET['back']) ? ('?back=' . (int)$_GET['back']) : '';
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Поиск питомца</div>
  </div>
</div>

<?php if ($error != false): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <?=\core\Security::escape($error)?>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
    <form action="/search_pet<?=$searchBackParam?>" method="POST">
      <?=\core\Security::csrfField()?>
      <div class="mb3">Введите имя питомца</div>
      <input type="text" class="login_input" name="name" value="<?=$searchQueryVal?>">
      <div class="mt10">
        <button type="submit" class="bbtn_submit compact">
          <span class="bbtn"><span class="br"><span class="bc plr5">Искать</span></span></span>
        </button>
      </div>
    </form>
  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c">
      <a href="/<?=\core\Security::escape($back[1])?>" class="mb_ttl back"><span>Назад к <?=\core\Security::escape($back[0])?></span></a>
    </div></div></div>
  </div></div></div></div></div>
</div>
