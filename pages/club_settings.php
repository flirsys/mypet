<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr"><div class="tc">Управление клубом: <?=htmlspecialchars($club['name'])?></div></div>
</div>

<div class="msg mrg_msg1 mt10 mb5 c_brown4">
  <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr font_13">
    <a href="/club_settings?id=<?=$club['id']?>&amp;tab=main" class="<?=$tab === 'main' ? 'online_link1' : 'online_link0'?>">Общие</a>
    <?php if ((int)$member['role'] >= \core\Club::ROLE_DEPUTY): ?>
      <span class="plr5 ib">|</span>
      <a href="/club_settings?id=<?=$club['id']?>&amp;tab=about" class="<?=$tab === 'about' ? 'online_link1' : 'online_link0'?>">О клубе</a>
      <span class="plr5 ib">|</span>
      <a href="/club_settings?id=<?=$club['id']?>&amp;tab=gerb" class="<?=$tab === 'gerb' ? 'online_link1' : 'online_link0'?>">Герб</a>
    <?php endif; ?>
    <?php if ((int)$member['role'] >= \core\Club::ROLE_CURATOR): ?>
      <span class="plr5 ib">|</span>
      <a href="/club_settings?id=<?=$club['id']?>&amp;tab=hint" class="<?=$tab === 'hint' ? 'online_link1' : 'online_link0'?>">Объявление</a>
    <?php endif; ?>
    <?php if ((int)$member['role'] >= \core\Club::ROLE_DIRECTOR): ?>
      <span class="plr5 ib">|</span>
      <a href="/club_settings?id=<?=$club['id']?>&amp;tab=rename" class="<?=$tab === 'rename' ? 'online_link1' : 'online_link0'?>">Имя</a>
    <?php endif; ?>
  </div></div></div></div></div>
</div>

<!-- NOTICES -->
<?php if (!empty($error)): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 warning cntr p5 font_14">
      <?=htmlspecialchars($error)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($success)): ?>
  <div class="msg mrg_msg1 mt5 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 ok cntr p5 font_14">
      <?=htmlspecialchars($success)?>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- TAB CONTENT: MAIN -->
<?php if ($tab === 'main'): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <div class="cntr mb10">
        <?php if (!empty($club['gerb'])): ?>
          <img class="item_icon" src="/view/image/item/herb<?=$club['gerb']?>.png" alt="Герб"><br>
        <?php endif; ?>
        <span class="bold c_brown3 font_16"><?=htmlspecialchars($club['name'])?></span><br>
        <span class="font_12 c_gray">Уровень клуба: <?=$club['level']?> &bull; Участников: <?=$club['members_count']?></span>
      </div>

      <div class="p5">
        <b>Ваша должность:</b> <?=htmlspecialchars($member['role_name'] ?? 'Участник')?><br>
        <b>В казне:</b> <img class="price_img" src="/view/image/icons/coin.png"><?=$club['coin']?> монет, <img class="price_img" src="/view/image/icons/heart.png"><?=$club['heart']?> сердечек
      </div>
    </div></div></div></div></div>
  </div>

  <div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_budget_history?id=<?=$club['id']?>" class="mb_ttl cup">Казна и вклады</a></div></div></div>
    <?php if ((int)$member['role'] >= \core\Club::ROLE_CURATOR): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/assign?id=<?=$club['id']?>" class="mb_ttl edit">Управление участниками</a></div></div></div>
    <?php endif; ?>
    <?php if (!empty($canClaimLead)): ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club_settings?id=<?=$club['id']?>&amp;claim_leader=1" class="mb_ttl best" onclick="return confirm('Принять руководство клубом?');">Принять руководство клубом</a></div></div></div>
    <?php endif; ?>
    <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/leave_club?id=<?=$club['id']?>" class="mb_ttl error">Покинуть клуб</a></div></div></div>
  </div></div></div></div></div></div>

<!-- TAB CONTENT: ABOUT -->
<?php elseif ($tab === 'about'): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <form action="/club_settings?id=<?=$club['id']?>&amp;tab=about" method="POST">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="action" value="about">
        <b>Информация и девиз клуба:</b><br>
        <textarea name="about" rows="3" class="thread_text"><?=htmlspecialchars($club['about'] ?? '')?></textarea><br>
        <span class="gray_color font_12">Не более 100 символов</span><br>
        <div class="bbtn_sm mt5"><div class="br">
          <input type="submit" value="Сохранить">
        </div></div>
      </form>
    </div></div></div></div></div>
  </div>

<!-- TAB CONTENT: GERB -->
<?php elseif ($tab === 'gerb'): ?>
  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 cntr">
      <div class="mb5 font_14 bold">Выберите герб для клуба:</div>
      <?php for ($i = 1; $i <= 5; $i++): ?>
        <a class="nd" href="/club_settings?id=<?=$club['id']?>&amp;tab=gerb&amp;gerb_id=<?=$i?>">
          <img class="m3" style="<?=(int)($club['gerb'] ?? 0) === $i ? 'border: 2px solid #558b2f; border-radius: 4px;' : ''?>" src="/view/image/item/herb<?=$i?>.png" alt="">
        </a>
      <?php endfor; ?>
      <br>
      <?php for ($i = 6; $i <= 10; $i++): ?>
        <a class="nd" href="/club_settings?id=<?=$club['id']?>&amp;tab=gerb&amp;gerb_id=<?=$i?>">
          <img class="m3" style="<?=(int)($club['gerb'] ?? 0) === $i ? 'border: 2px solid #558b2f; border-radius: 4px;' : ''?>" src="/view/image/item/herb<?=$i?>.png" alt="">
        </a>
      <?php endfor; ?>
    </div></div></div></div></div>
  </div>

  <div class="msg mrg_msg1 mt10 c_brown3">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_13">
      Цена любого герба: <img src="/view/image/icons/coin.png" class="price_img"> 10 000 монет из казны клуба
    </div></div></div></div></div>
  </div>

<!-- TAB CONTENT: HINT -->
<?php elseif ($tab === 'hint'): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <form action="/club_settings?id=<?=$club['id']?>&amp;tab=hint" method="POST">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="action" value="hint">
        <span class="orange_dark2 bold">Текст клубного объявления дня:</span><br>
        <textarea name="text" class="thread_text" rows="4"><?=htmlspecialchars($club['hint'] ?? '')?></textarea><br>
        <div class="bbtn_sm mt5"><div class="br">
          <input type="submit" value="Опубликовать">
        </div></div>
      </form>
    </div></div></div></div></div>
  </div>

<!-- TAB CONTENT: RENAME -->
<?php elseif ($tab === 'rename'): ?>
  <div class="msg mrg_msg1 mt10 c_brown4">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 font_14">
      <form action="/club_settings?id=<?=$club['id']?>&amp;tab=rename" method="POST">
        <?=\core\Security::csrfField()?>
        <input type="hidden" name="action" value="rename">
        <b>Новое имя клуба:</b><br>
        <input type="text" name="name" value="<?=htmlspecialchars($club['name'])?>"><br>
        <div class="mt5">
          <div class="bbtn_sm"><div class="br">
            <input type="submit" value="Переименовать">
          </div></div>
        </div>
        <span class="orange_dark2 font_13">Стоимость: <img class="price_img" src="/view/image/icons/coin.png"> 1000 монет</span>
      </form>
    </div></div></div></div></div>
  </div>
<?php endif; ?>

<!-- COMMON BACK BUTTON -->
<div class="marea mt10"><div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
  <div class="mbtn"><div class="mb_r"><div class="mb_c"><a href="/club?id=<?=$club['id']?>" class="mb_ttl back">Назад в клуб</a></div></div></div>
</div></div></div></div></div></div>
