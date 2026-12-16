<?php
  $sendFlashOk = $_SESSION['flash_ok'] ?? null;
  $sendFlashErr = $_SESSION['flash_err'] ?? null;
  unset($_SESSION['flash_ok'], $_SESSION['flash_err']);
  $targetUid = (int)$user['id'];
  $targetNameEsc = \core\Security::escape($user['name']);
  $confirmDelDialog = !$is_gift && (isset($_GET['confirm_del']) || isset($_GET['delete']));
?>

<?php if ($confirmDelDialog): ?>
  <div class="lplate mt10">
    <div class="wr_c1">
      <div class="wr_c2">
        <div class="wr_c3 p4">
          <div class="orange_dark2 bold mb5">Удалить переписку с <?=$targetNameEsc?>?</div>
          <div class="confirm_actions">
            <form action="/send?id=<?=$targetUid?>" method="POST" class="inline_form">
              <?=\core\Security::csrfField()?>
              <input type="hidden" name="del_dialog" value="1">
              <button type="submit" class="bbtn_submit compact">
                <span class="bbtn_red"><span class="br"><span class="bc plr5">Удалить</span></span></span>
              </button>
            </form>
            <a class="bbtn" href="/send?id=<?=$targetUid?>">
              <span class="br"><span class="bc plr5">Отмена</span></span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>

<div class="ttl lgreen mrg_ttl mt10">
  <div class="tr">
    <div class="tc">
      <?=$is_gift ? 'Подарок' : 'Почта'?> для
      <?php if ($targetUid > 0): ?>
        <a href="/view_profile?pet_id=<?=$targetUid?>" class="pet_name"><?=$targetNameEsc?></a>
      <?php else: ?>
        <span class="pet_name"><?=$targetNameEsc?></span>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php if (!empty($sendFlashErr)): ?>
  <div class="lplate warning mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($sendFlashErr)?></div></div></div>
  </div>
<?php endif; ?>

<?php if (!empty($sendFlashOk)): ?>
  <div class="lplate succes mt10">
    <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4"><?=\core\Security::escape($sendFlashOk)?></div></div></div>
  </div>
<?php endif; ?>

<?php if ($is_gift): ?>
  <div class="msg mrg_msg2 mt32">
    <div class="wr_bg">
      <div class="wr_c3 m-3">
        <div class="wr_c4 c_brown4">
          <div class="ttl lyell mmt">
            <div class="tr">
              <div class="tc">Простые <img class="price_img" src="/view/image/icons/coin.png" alt="">25</div>
            </div>
          </div>
          <div class="mb5">
            <?php foreach ($gifts_list['default'] as $g): ?>
              <a href="/send?id=<?=$targetUid?>&amp;gift=<?=(int)$g['id']?>"><img class="m2" src="/view/image/item/present<?=(int)$g['id']?>.png" alt=""></a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="msg mrg_msg2 mt32">
    <div class="wr_bg">
      <div class="wr_c3 m-3">
        <div class="wr_c4 c_brown4">
          <div class="ttl lyell mmt">
            <div class="tr">
              <div class="tc">Премиум <img class="price_img" src="/view/image/icons/coin.png" alt="">275</div>
            </div>
          </div>
          <div class="mb5">
            <?php foreach ($gifts_list['premium'] as $g): ?>
              <a href="/send?id=<?=$targetUid?>&amp;gift=<?=(int)$g['id']?>"><img class="m2" src="/view/image/item/present<?=(int)$g['id']?>.png" alt=""></a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="msg mrg_msg2 mt32">
    <div class="wr_bg">
      <div class="wr_c3 m-3">
        <div class="wr_c4 c_brown4">
          <div class="ttl lyell mmt">
            <div class="tr">
              <div class="tc">VIP <img class="price_img" src="/view/image/icons/coin.png" alt="">700</div>
            </div>
          </div>
          <div class="mb5">
            <?php foreach ($gifts_list['vip'] as $g): ?>
              <a href="/send?id=<?=$targetUid?>&amp;gift=<?=(int)$g['id']?>"><img class="m2" src="/view/image/item/present<?=(int)$g['id']?>.png" alt=""></a>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/send?id=<?=$targetUid?>" class="mb_ttl back"><span>Назад</span></a>
      </div></div></div>
    </div></div></div></div></div>
  </div>
<?php else: ?>
  <?php if ($error != false): ?>
    <div class="lplate warning mt10 mb10">
      <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
        <?=\core\Security::escape($error)?>
      </div></div></div>
    </div>
  <?php endif; ?>

  <?php if ($targetUid === 0): ?>
    <div class="lplate mt10 mb10">
      <div class="wr_c1"><div class="wr_c2"><div class="wr_c3 p4">
        Внимание: это служебный аккаунт.<br>На него нельзя отправить сообщение.
      </div></div></div>
    </div>
  <?php endif; ?>

  <?php if ($targetUid !== 0): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <?php if ($core->user['ban_time'] > time()): ?>
          <div class="center c_red">
            <span class="orange_dark2 font_13">Вы заблокированы до <?=$core->formatDate($core->user['ban_time'])?></span>
            <div class="hr mar4tb"></div>
            <a class="font_15 darkgreen_link" href="/send?id=<?=$targetUid?>">Обновить</a>
          </div>
        <?php else: ?>
          <form method="POST">
            <?=\core\Security::csrfField()?>
            <?php if ($gift != false): ?>
              <div class="mb5">
                <img src="/view/image/item/present<?=(int)$gift['id']?>.png" alt="">
                <div class="small c_brown3">Подпись к подарку (не обязательно)</div>
                <div class="mt2"><a href="/send?id=<?=$targetUid?>" class="link_gray font_12">Отменить подарок</a></div>
              </div>
            <?php endif; ?>

            <textarea rows="4" class="send_message" name="message_text"></textarea>
            <div class="form_actions_row">
              <button type="submit" class="bbtn_submit compact">
                <span class="bbtn"><span class="br"><span class="bc plr5"><?=$gift != false ? 'Отправить подарок' : 'Отправить'?></span></span></span>
              </button>
              <a class="darkgreen_link font_13" href="/send?id=<?=$targetUid?>&amp;gifts=1">
                <img class="price_img" src="/view/image/icons/gift.png" alt="">Подарить подарок
              </a>
            </div>
            <div class="small mt5 c_brown3">
              <?=$gift != false ? 'Стоимость подарка' : 'Стоимость сообщения'?>: <img class="price_img" src="/view/image/icons/<?=$price[0]?>.png" alt=""><?=(int)$price[1]?>
            </div>
          </form>
        <?php endif; ?>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <?php
    $count = 0;
    foreach ($mess->getMessages($my_id, $targetUid, $page_num) as $m):
      $from = (int)$m['from'] === (int)$my_id ? $core->user : $user;
      $fromId = (int)$from['id'];
      if ($fromId !== (int)$core->user['id'] && (int)$m['read'] === 0) $mess->setRead($m['id'], $core->user['id']);
      $_me = ($fromId === (int)$core->user['id']);
      $count++;
      $msgGift = $m['gift'] != null ? $gifts->getGift($m['gift']) : null;
      $fromOnline = !$_me && $fromId > 0 && \core\Core::isUserOnline($from, 150);
  ?>
    <div class="msg mrg_msg1 mt5 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4 post_msg">
        <div class="post_title">
          <span class="bold">
            <img src="<?=\core\Races::getSmallAvatar((int)($from['pet'] ?? 1))?>" class="pet_icon mb3" alt="">
            <?php if ($_me): ?>
              <a href="/profile">Я</a>
            <?php elseif ($fromId > 0): ?>
              <a href="/view_profile?pet_id=<?=$fromId?>"><?=\core\Security::escape($from['name'])?></a><?php if ($fromOnline): ?><img class="online_dot_ico" src="/view/image/icons/online.png" alt="Онлайн"><?php endif; ?>
            <?php else: ?>
              <span class="c_brown3"><?=\core\Security::escape($from['name'])?></span>
            <?php endif; ?>
          </span>
          <span class="post_date nowrap"><?=$core->formatDate($m['time'])?></span>
        </div>
        <div class="post_content">
          <?php if ($m['gift'] !== null && !is_array($msgGift)): ?>
            <div class="center m-gift">Подарок удалён</div>
          <?php elseif (is_array($msgGift)):
            $msgRareVal = (float)($msgGift['rare'] ?? 0);
            $msgRareFmt = $msgRareVal > 0 ? rtrim(rtrim(number_format($msgRareVal, 3, '.', ''), '0'), '.') : '0';
          ?>
            <div class="center m-gift" style="background-color: <?=$gifts->getGradientColor($msgRareVal * 100)?>;">
              <img src="/view/image/item/present<?=(int)$msgGift['giftid']?>.png" style="width: 60px;" alt="">
              <br><span>Редкость: <?=$msgRareFmt?></span>
              <?=$msgGift['text'] != '' ? '<div>' . $core->lowBB($msgGift['text']) . '</div>' : ''?>
            </div>
          <?php endif; ?>
          <?php if (trim((string)$m['text']) !== ''): ?>
            <div class="<?=is_array($msgGift) ? 'mt5 ' : ''?><?=$_me ? 'c_blue4' : ''?>"><?=$core->BB($m['text'])?></div>
          <?php endif; ?>
        </div>
      </div></div></div></div></div>
    </div>
  <?php endforeach; ?>

  <?php if ($count <= 0): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        Сообщений нет
      </div></div></div></div></div>
    </div>
  <?php elseif ($maxpage > 1): ?>
    <div class="msg mrg_msg1 mt10 c_brown4">
      <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
        <?=$core::renderPagination($page_num, $maxpage, '?id=' . $targetUid)?>
      </div></div></div></div></div>
    </div>
  <?php endif; ?>

  <div class="marea mt10">
    <div class="wr_bg"><div class="wr_c1"><div class="wr_c2"><div class="wr_c3"><div class="wr_c4">
      <?php if ($count > 0): ?>
        <div class="mbtn"><div class="mb_r"><div class="mb_c">
          <a href="/send?id=<?=$targetUid?>&amp;confirm_del=1" class="mb_ttl error"><span>Удалить переписку</span></a>
        </div></div></div>
      <?php endif; ?>
      <div class="mbtn"><div class="mb_r"><div class="mb_c">
        <a href="/messages" class="mb_ttl back"><span>Почта</span></a>
      </div></div></div>
    </div></div></div></div></div>
  </div>
<?php endif; ?>
