<?php
  $msgFlashOk = $_SESSION['flash_ok'] ?? null;
  $msgFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $confirmDelRead = isset($_GET['confirm_del_read']);
?>
<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">Почта</div>
  </div>
</div>

<?php if ($core->isBanned()): ?>
  <?=$core->renderBanNotice()?>
<?php endif; ?>

<?php if (!empty($msgFlashErr)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($msgFlashErr)?></div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($msgFlashOk)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($msgFlashOk)?></div></div></div>
  </div>
<?php endif; ?>

<?php if ($confirmDelRead): ?>
  <div class="lplate mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
      <div class="orange_dark2 bold mb5">Удалить все прочитанные сообщения?</div>
      <div class="confirm_actions">
        <form action="/messages" method="POST" class="inline_form">
          <?=\core\Security::csrfField()?>
          <input type="hidden" name="del_read" value="1">
          <button type="submit" class="bbtn_submit compact">
            <span class="bbtn_red"><span class="br"><span class="bc plr5">Удалить</span></span></span>
          </button>
        </form>
        <a class="bbtn" href="/messages"><span class="br"><span class="bc plr5">Отмена</span></span></a>
      </div>
    </div></div></div>
  </div>
<?php endif; ?>

<div class="msg mrg_msg1 mt10 c_brown4">
  <div class="wr_bg">
    <div class="wr_c1">
      <div class="wr_c2">
        <div class="wr_c3">
          <div class="wr_c4 p5">
            <div class="posters font_14">
              <?php
                $count = 0;
                foreach ($mess->getChats($core->user['id'], $page_num) as $m) {
                  $partnerId = (int)$m['partner_id'];
                  $uRow = isset($m['user_name']) ? [
                    'id' => $partnerId,
                    'name' => $m['user_name'],
                    'pet' => isset($m['user_pet']) ? (int)$m['user_pet'] : 1,
                    'online_time' => (int)($m['user_online_time'] ?? 0),
                    'settings' => $m['user_settings'] ?? null,
                  ] : $core->getUser($partnerId, null, false);
                  if (!$uRow) {
                    $uRow = ['id' => $partnerId, 'name' => 'Система', 'pet' => 1, 'online_time' => 0];
                  }
                  $read = $m['unread_count'] <= 0;
                  $count++;
                  $gift = $m['gift'] != null;
                  $petAva = \core\Races::getSmallAvatar((int)($uRow['pet'] ?? 1));
                  $isPartnerOnline = $partnerId > 0 && \core\Core::isUserOnline($uRow, 150);
              ?>
                <div class="poster mb3">
                  <div class="post_lint2 mb3">
                    <div class="pl_cont">
                      <img class="price_img mt2 mr2" src="<?=$petAva?>" alt="">
                      <?php if ($partnerId > 0): ?>
                        <a href="/view_profile?pet_id=<?=$partnerId?>"><?=\core\Security::escape($uRow['name'])?><?php if ($isPartnerOnline): ?><img class="price_img" src="/view/image/icons/online.png" alt=""><?php endif; ?></a>:
                      <?php else: ?>
                        <span class="bold c_brown3"><?=\core\Security::escape($uRow['name'])?></span>:
                      <?php endif; ?>
                      <a href="/send?id=<?=$partnerId?>" class="<?=$read ? 'read_post' : 'unread_post'?> mw">
                        <?=$gift ? 'Подарок ' : ''?><?=$core->lowBB($m['text'])?>
                      </a>
                    </div>
                    <div class="pl_date">
                      <a href="/send?id=<?=$partnerId?>" class="<?=$read ? 'read_post' : 'unread_post'?> td_no">
                        <?=$core->formatDate($m['time'])?>
                      </a>
                    </div>
                  </div>
                </div>
              <?php } ?>
            </div>
            <?php if ($count <= 0): ?>
              <div class="marea_empty">Сообщений нет</div>
            <?php else: ?>
              <?=$core::renderPagination($page_num, $maxpage)?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="marea mt10">
  <div class="wr_bg">
    <div class="wr_c1">
      <div class="wr_c2">
        <div class="wr_c3">
          <div class="wr_c4">
            <div class="mbtn"><div class="mb_r"><div class="mb_c">
              <a href="/friend_list" class="mb_ttl friends"><span>Друзья</span></a>
            </div></div></div>
            <div class="mbtn"><div class="mb_r"><div class="mb_c">
              <a href="/black_list" class="mb_ttl black_list"><span>Чёрный список</span></a>
            </div></div></div>
            <div class="mbtn"><div class="mb_r"><div class="mb_c">
              <a href="/messages?confirm_del_read=1" class="mb_ttl error"><span>Удалить все прочитанные</span></a>
            </div></div></div>
            <form action="/messages" method="POST" class="block_form">
              <?=\core\Security::csrfField()?>
              <input type="hidden" name="mark_all" value="1">
              <div class="mbtn"><div class="mb_r"><div class="mb_c">
                <button type="submit" class="mbtn_submit"><span class="mb_ttl check"><span>Отметить все как прочитанные</span></span></button>
              </div></div></div>
            </form>
            <div class="mbtn"><div class="mb_r"><div class="mb_c">
              <a href="/profile" class="mb_ttl back"><span>Назад</span></a>
            </div></div></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
