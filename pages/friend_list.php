<div class="ttl lgreen mrg_ttl mt10"><div class="tr"><div class="tc">Друзья</div></div></div>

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
      <?php if (empty($friends)): ?>
        <div class="center">Ваш список друзей пуст</div>
      <?php else: ?>
        <?php foreach ($friends as $f):
          $petAva = !empty($f['pet']) ? (int)$f['pet'] : 1;
          $isOnline = (time() - (int)($f['online_time'] ?? 0)) < 300;
        ?>
          <div class="mb3">
            <img class="price_img" src="/view/image/avatar_s<?=$petAva?>.png" alt="">
            <span class="mr10">
              <a href="/profile?id=<?=$f['friend_id']?>" class="online_pet"><?=htmlspecialchars($f['name'])?></a>
              <?php if ($isOnline): ?><img class="price_img" src="/view/image/icons/online.png" alt=""><?php endif; ?>
            </span>
            <a href="/send?id=<?=$f['friend_id']?>" class="green_link"><img src="/view/image/icons/post.png" class="price_img" alt="">Написать</a> |
            <a href="/friend_list?remove=<?=$f['friend_id']?>" class="link_gray"><img src="/view/image/icons/error.png" class="price_img" alt="Убрать"></a>
            <br>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div></div></div></div></div>
</div>

<div class="msg mrg_msg1 mt5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <form action="/friend_list" method="POST">
      <?=\core\Security::csrfField()?>
      <div class="mb3 font_14">Введите имя игрока</div>
      <input type="text" class="login_input" name="friend_name" value="" required><br>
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
    Это список ваших друзей, чтобы вам было удобнее отправлять им сообщения
  </div></div></div></div></div>
</div>

<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/messages" class="mb_ttl back">Почта</a></div></div></div>
</div></div></div></div></div></div>
