<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc"><?=htmlspecialchars($targetUser['name'])?>, <?=htmlspecialchars($targetRoleName)?></div>
  </div>
</div>

<?php if (!empty($error)): ?>
  <div class="msg mrg_msg1 mt10 c_red">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p10">
      <?=htmlspecialchars($error)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
  <div class="msg mrg_msg1 mt10 c_green">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p10">
      <?=htmlspecialchars($success)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p10">
    <div class="font_14"><span class="orange_dark2">Изменить звание на:</span><br></div>
    <div class="hr ib mt7 mb5"></div>

    <?php for ($r = 1; $r <= 6; $r++): ?>
      <?php
        $roleConst = \core\Club::$rankToRole[$r];
        $roleName = \core\Club::$roleNames[$roleConst];
        $roleDesc = \core\Club::$rankDescriptions[$r];
        $isCurrent = ($r === $targetRankId);
      ?>
      <div class="mt5">
        <a href="/assign_rank?pet_id=<?=$petId?>&amp;rank_id=<?=$r?>" class="<?=$isCurrent ? 'bbtn_red' : 'bbtn'?>">
          <span class="br"><span class="bc plr5"><?=htmlspecialchars($roleName)?></span></span>
        </a>
      </div>
      <span class="orange_dark2"><?=htmlspecialchars($roleDesc)?></span>
      <div class="hr ib mt7 mb5"></div>
    <?php endfor; ?>

    <div class="mt10">
      <a href="/kick?pet_id=<?=$petId?>" class="bbtn" onclick="return confirm('Вы уверены, что хотите исключить игрока из клуба?');">
        <span class="br"><span class="bc plr5">
          <img class="price_img" src="/view/image/icons/error.png" alt=""> Выгнать
        </span></span>
      </a>
    </div>

  </div></div></div></div></div>
</div>

<div class="marea mt10">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn">
      <div class="mb_r">
        <div class="mb_c">
          <a href="/view_profile?pet_id=<?=$petId?>" class="mb_ttl back">Назад к игроку</a>
        </div>
      </div>
    </div>
  </div></div></div></div></div>
</div>
