<?php
require_once __DIR__.'/inc/config.php';
/** @var PDO $pdo */   // $pdo
require_once __DIR__.'/inc/i18n.php';
header('Content-Type: application/json; charset=utf-8');

function jres($arr){
  echo json_encode($arr, JSON_UNESCAPED_UNICODE);
  exit;
}
function jerr($http, $key){
  http_response_code($http);
  jres(['ok'=>false,'error'=>t($key), 'lang'=>($GLOBALS['lang'] ?? 'ar')]);
}
function jok($payload=[]){
  $payload['ok']=true;
  $payload['lang']=$GLOBALS['lang'] ?? 'ar';
  jres($payload);
}

function evt_label($type){
  static $map=['MOTION'=>'evt_motion','STATUS_CHANGE'=>'evt_status_change','LIGHT_CHANGE'=>'evt_light_change'];
  return t($map[$type] ?? $type);
}
function src_label($src){
  static $map=['MANUAL'=>'src_manual','SIM'=>'src_sim','SYSTEM'=>'src_system'];
  return t($map[$src] ?? $src);
}


$action = $_GET['action'] ?? $_POST['action'] ?? '';
if (!isset($_SESSION['uid']) && $action !== 'health') {
  jerr(401,'err_unauthorized');
}


switch ($action) {

  case 'health':
    jok(['time'=>time()]);
    break;

  case 'list_lamps':
    $q = trim($_GET['q'] ?? '');
    if ($q !== '') {
      $stmt = $pdo->prepare(
        "SELECT * FROM lamps
         WHERE name LIKE ? OR zone LIKE ? OR lamp_code LIKE ?
         ORDER BY id"
      );
      $like = "%{$q}%";
      $stmt->execute([$like,$like,$like]);
    } else {
      $stmt = $pdo->query("SELECT * FROM lamps ORDER BY id");
    }
    $lamps = $stmt->fetchAll();
    jok(['lamps'=>$lamps]);
    break;

  case 'get_events':
    $stmt = $pdo->query(
      "SELECT e.*, l.name AS lamp_name
       FROM events e
       JOIN lamps l ON e.lamp_id=l.id
       ORDER BY e.id DESC
       LIMIT 100"
    );
    $rows = $stmt->fetchAll();
    
    foreach ($rows as &$r) {
      $r['event_type_label'] = evt_label($r['event_type']);
      $r['source_label']     = src_label($r['source']);
    }
    unset($r);
    jok(['events'=>$rows]);
    break;

  case 'set_status':
    csrf_check();
    $lamp_id    = (int)($_POST['lamp_id'] ?? 0);
    $status     = strtoupper(trim($_POST['status'] ?? 'OFF'));      
    $brightness = max(0, min(100, (int)($_POST['brightness'] ?? 0)));
    $mode       = strtoupper(trim($_POST['mode'] ?? 'MANUAL'));     

    if ($lamp_id<=0 || !in_array($status,['OFF','DIM','ON'],true) || !in_array($mode,['AUTO','MANUAL'],true)) {
      jerr(400,'err_invalid_input');
    }

    $pdo->beginTransaction();
    $pdo->prepare("UPDATE lamps SET status=?, brightness=?, mode=?, last_seen=NOW() WHERE id=?")
        ->execute([$status,$brightness,$mode,$lamp_id]);
    $pdo->prepare("INSERT INTO events (lamp_id,event_type,source,value) VALUES (?,?,?,?)")
        ->execute([$lamp_id,'STATUS_CHANGE','MANUAL', json_encode(['status'=>$status,'brightness'=>$brightness], JSON_UNESCAPED_UNICODE)]);
    $pdo->commit();
    jok();
    break;

  case 'set_mode':
    csrf_check();
    $lamp_id = (int)($_POST['lamp_id'] ?? 0);
    $mode    = strtoupper(trim($_POST['mode'] ?? 'AUTO'));
    if ($lamp_id<=0 || !in_array($mode,['AUTO','MANUAL'],true)) { jerr(400,'err_invalid_input'); }
    $pdo->prepare("UPDATE lamps SET mode=? WHERE id=?")->execute([$mode,$lamp_id]);
    jok();
    break;

  case 'simulate_motion':
    csrf_check();
    $lamp_id = (int)($_POST['lamp_id'] ?? 0);
    if ($lamp_id<=0) { jerr(400,'err_invalid_input'); }

   
    $idle_to_dim      = (int)($pdo->query("SELECT `value` FROM settings WHERE `key`='idle_to_dim_seconds'")->fetchColumn() ?: 120);
    $motion_to_bright = (int)($pdo->query("SELECT `value` FROM settings WHERE `key`='motion_to_bright_seconds'")->fetchColumn() ?: 60);

    $pdo->beginTransaction();
    $pdo->prepare("UPDATE sensors SET last_value='1', updated_at=NOW() WHERE lamp_id=? AND sensor_type='MOTION'")->execute([$lamp_id]);
    $pdo->prepare("UPDATE lamps SET status='ON', brightness=100, last_seen=NOW() WHERE id=? AND mode='AUTO'")->execute([$lamp_id]);
    $pdo->prepare("INSERT INTO events (lamp_id,event_type,source,value) VALUES (?,?,?,?)")->execute([$lamp_id,'MOTION','SIM','1']);
    $pdo->commit();

    jok(['hint'=>t('hint_motion_on')]);
    break;

  case 'update_light':
    csrf_check();
    $lamp_id = (int)($_POST['lamp_id'] ?? 0);
    $lux     = (int)($_POST['lux'] ?? 70);
    if ($lamp_id<=0) { jerr(400,'err_invalid_input'); }

   
    $light_threshold = (int)($pdo->query("SELECT `value` FROM settings WHERE `key`='light_threshold'")->fetchColumn() ?: 40);

    $pdo->beginTransaction();
    $pdo->prepare("UPDATE sensors SET last_value=?, updated_at=NOW() WHERE lamp_id=? AND sensor_type='LIGHT'")
        ->execute([$lux,$lamp_id]);

    if ($lux < $light_threshold) {
      $pdo->prepare("UPDATE lamps SET status='ON', brightness=100 WHERE id=? AND mode='AUTO'")->execute([$lamp_id]);
    } else {
      $pdo->prepare("UPDATE lamps SET status='DIM', brightness=30 WHERE id=? AND mode='AUTO'")->execute([$lamp_id]);
    }

    $pdo->prepare("INSERT INTO events (lamp_id,event_type,source,value) VALUES (?,?,?,?)")
        ->execute([$lamp_id,'LIGHT_CHANGE','SIM', strval($lux)]);
    $pdo->commit();

    jok();
    break;

  default:
    jerr(400,'err_unknown_action');
}