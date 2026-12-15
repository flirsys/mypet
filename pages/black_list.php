<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Черный список</div></div></div>

<?php if (!empty($error)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 warning cntr font_14">
      <?=htmlspecialchars($error)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 c_green cntr font_14">
      <?=htmlspecialchars($success)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 p10">
    <div class="left font_14">
      <?php if (empty($blocked)): ?>
        <div class="center">Ваш черный список пуст</div>
      <?php else: ?>
        <?php foreach ($blocked as $b):
          $petAva = !empty($b['pet']) ? (int)$b['pet'] : 1;
        ?>
          <div class="mb3">
            <img class="price_img" src="/view/image/avatar_s<?=$petAva?>.png" alt="">
            <span class="mr10">
              <a href="/profile?id=<?=$b['target_id']?>" class="online_pet"><?=htmlspecialchars($b['name'])?></a>
            </span>
            <a href="/black_list?remove=<?=$b['target_id']?>" class="link_gray"><img src="/view/image/icons/error.png" class="price_img" alt="Убрать"></a>
            <br>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <form action="/black_list" method="POST">
      <?=\core\Security::csrfField()?>
      <div class="mb3 font_14">Имя игрока:</div>
      <input type="text" class="login_input" name="target_name" value="" required><br>
      <div class="cntr pt5">
        <div class="bbtn_sm"><div class="br">
          <input type="submit" value="Добавить">
        </div></div>
      </div>
    </form>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt5 c_brown3">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    Игроки из черного списка не смогут отправлять вам письма
  </div></div></div></div></div>
</div>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/messages" class="mb_ttl back">Почта</a></div></div></div>
</div></div></div></div></div></div>
