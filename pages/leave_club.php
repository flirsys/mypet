<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Покинуть клуб</div></div></div>

<?php if ($core->isBanned()): ?>
  <?=$core->renderBanNotice()?>
<?php else: ?>
<?php if (!empty($error)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4 font_14">
      <?=\core\Security::escape($error)?>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_14 p10">
    Вы действительно хотите покинуть клуб «<span class="bold green_dark"><?=\core\Security::escape($club['name'])?></span>»?
    <div class="confirm_actions mt10">
      <form action="/leave_club?id=<?=(int)$club['id']?>" method="POST" class="inline_form">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="confirm" value="1">
        <button type="submit" class="bbtn_submit compact">
          <span class="bbtn_red"><span class="br"><span class="bc plr5">Да, покинуть клуб</span></span></span>
        </button>
      </form>
      <a href="/club_settings?id=<?=(int)$club['id']?>" class="bbtn"><span class="br"><span class="bc plr5">Отмена</span></span></a>
    </div>
  </div></div></div></div></div>
</div>
<?php endif; ?>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_settings?id=<?=(int)$club['id']?>" class="mb_ttl back"><span>Назад в настройки</span></a></div></div></div>
</div></div></div></div></div></div>
