<?php
// ============================================================
// MAIRIE DE N'DJAMÉNA — API REST v2
// Déposer ce fichier dans : /votre-site/api/api.php
// Configurer DB_USER et DB_PASS selon votre phpMyAdmin
// ============================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'mairie_ndjamena');
define('DB_USER', 'root');   // ← MODIFIER
define('DB_PASS', '');       // ← MODIFIER
define('DB_CHARSET', 'utf8mb4');

// ─── CORS ─────────────────────────────────────────────────────
header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(200); exit; }

// ─── DB ───────────────────────────────────────────────────────
function db(): PDO {
    static $pdo = null;
    if (!$pdo) {
        $dsn = "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=".DB_CHARSET;
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);
    }
    return $pdo;
}

// ─── HELPERS ──────────────────────────────────────────────────
function ok($data, int $code = 200): void {
    http_response_code($code);
    echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}
function err(string $msg, int $code = 400): void {
    http_response_code($code);
    echo json_encode(['success' => false, 'error' => $msg], JSON_UNESCAPED_UNICODE);
    exit;
}
function body(): array {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}
function qstr(): array { return $_GET; }
function nextRef(PDO $db, string $prefix, string $table, string $col): string {
    $year = date('Y');
    $stmt = $db->prepare("SELECT COALESCE(MAX(CAST(SUBSTRING_INDEX($col,'-',-1) AS UNSIGNED)),0) FROM $table WHERE $col LIKE ?");
    $stmt->execute(["$prefix-$year-%"]);
    return sprintf("$prefix-$year-%04d", (int)$stmt->fetchColumn() + 1);
}
function log_activite(PDO $db, $uid, string $action, string $entite, $eid, string $info): void {
    try { $db->prepare("INSERT INTO activite_log(user_id,action,entite,entite_id,details,ip_address) VALUES(?,?,?,?,?,?)")->execute([$uid,$action,$entite,$eid,json_encode(['info'=>$info]),$_SERVER['REMOTE_ADDR']??'']); } catch(Throwable){}
}

// ─── ROUTEUR ──────────────────────────────────────────────────
$uri    = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
// Enlever le préfixe du dossier si présent
$uri    = preg_replace('#^.*?api\.php/?#', '', $uri);
$parts  = array_values(array_filter(explode('/', $uri)));
$method = $_SERVER['REQUEST_METHOD'];
$res    = $parts[0] ?? '';
$id     = isset($parts[1]) ? (int)$parts[1] : null;

try {
    switch($res) {
        case 'ping':      ok(['status'=>'ok','ts'=>date('c')]); break;
        case 'stats':     handleStats(); break;
        case 'naissances':
            if ($method==='GET' && !$id)  listNaissances();
            elseif($method==='GET' && $id) getNaissance($id);
            elseif($method==='POST')       createNaissance();
            elseif($method==='PUT' && $id) updateNaissance($id);
            elseif($method==='DELETE'&&$id)deleteRow('naissances',$id);
            break;
        case 'mariages':
            if ($method==='GET' && !$id)  listMariages();
            elseif($method==='GET' && $id) getMariage($id);
            elseif($method==='POST')       createMariage();
            elseif($method==='PUT' && $id) updateMariage($id);
            elseif($method==='DELETE'&&$id)deleteRow('mariages',$id);
            break;
        case 'deces':
            if ($method==='GET' && !$id)  listDeces();
            elseif($method==='GET' && $id) getDeces($id);
            elseif($method==='POST')       createDeces();
            elseif($method==='PUT' && $id) updateDeces($id);
            elseif($method==='DELETE'&&$id)deleteRow('deces',$id);
            break;
        case 'permis':
            if ($method==='GET' && !$id)  listPermis();
            elseif($method==='GET' && $id) getPermis($id);
            elseif($method==='POST')       createPermis();
            elseif($method==='PUT' && $id) updatePermis($id);
            elseif($method==='DELETE'&&$id)deleteRow('permis_construire',$id);
            break;
        case 'parcelles':
            if ($method==='GET' && !$id)  listParcelles();
            elseif($method==='POST')       createParcelle();
            elseif($method==='PUT' && $id) updateParcelle($id);
            break;
        case 'infrastr':
            if ($method==='GET') listInfrastr();
            break;
        case 'courriers':
            if ($method==='GET' && !$id)  listCourriers();
            elseif($method==='POST')       createCourrier();
            elseif($method==='PUT' && $id) updateCourrier($id);
            break;
        case 'activite':   listActivite(); break;
        case 'recherche':  recherche(); break;
        default: err("Route inconnue: $method /$res", 404);
    }
} catch(PDOException $e) {
    err("Erreur base de données: ".$e->getMessage(), 500);
} catch(Throwable $e) {
    err("Erreur serveur: ".$e->getMessage(), 500);
}

// ═══════════════════════════════════════════════════════════════
// STATS DASHBOARD — données agrégées temps réel
// ═══════════════════════════════════════════════════════════════
function handleStats(): void {
    $db = db();
    $mois = date('Y-m');

    $q = fn(string $sql, array $p=[]) => (int)$db->prepare($sql)->execute($p) ? (int)$db->prepare($sql)->execute($p) : 0;

    // Helper propre
    $cnt = function(string $sql, array $p=[]) use ($db): int {
        $s = $db->prepare($sql); $s->execute($p); return (int)$s->fetchColumn();
    };

    $stats = [
        'population'           => $cnt("SELECT COUNT(*) FROM naissances WHERE statut='valide'"),
        'naissances_mois'      => $cnt("SELECT COUNT(*) FROM naissances WHERE DATE_FORMAT(date_naissance,'%Y-%m')=?"  ,[$mois]),
        'mariages_mois'        => $cnt("SELECT COUNT(*) FROM mariages   WHERE DATE_FORMAT(date_ceremonie,'%Y-%m')=?",[$mois]),
        'deces_mois'           => $cnt("SELECT COUNT(*) FROM deces       WHERE DATE_FORMAT(date_deces,'%Y-%m')=?"    ,[$mois]),
        'naissances_attente'   => $cnt("SELECT COUNT(*) FROM naissances WHERE statut='en_attente'"),
        'deces_attente'        => $cnt("SELECT COUNT(*) FROM deces       WHERE statut='en_attente'"),
        'actes_attente'        => $cnt("SELECT COUNT(*) FROM naissances WHERE statut='en_attente'")
                                + $cnt("SELECT COUNT(*) FROM deces       WHERE statut='en_attente'"),
        'permis_actifs'        => $cnt("SELECT COUNT(*) FROM permis_construire WHERE statut IN('recu','en_instruction','complementaire')"),
        'permis_accordes_mois' => $cnt("SELECT COUNT(*) FROM permis_construire WHERE statut='accorde' AND DATE_FORMAT(date_decision,'%Y-%m')=?",[$mois]),
        'permis_retard'        => $cnt("SELECT COUNT(*) FROM permis_construire WHERE statut IN('recu','en_instruction') AND date_limite < CURDATE()"),
        'permis_refuses'       => $cnt("SELECT COUNT(*) FROM permis_construire WHERE statut='refuse'"),
        'courriers_non_traites'=> $cnt("SELECT COUNT(*) FROM courriers WHERE statut='non_traite'"),
        'parcelles_total'      => $cnt("SELECT COUNT(*) FROM parcelles"),
        'litiges_fonciers'     => $cnt("SELECT COUNT(*) FROM parcelles WHERE statut='litige'"),
        'infra_en_cours'       => $cnt("SELECT COUNT(*) FROM infrastructures WHERE statut='en_cours'"),
        'mariages_celebres'    => $cnt("SELECT COUNT(*) FROM mariages WHERE statut='celebre' AND DATE_FORMAT(date_ceremonie,'%Y-%m')=?",[$mois]),
    ];

    // Graphique 12 derniers mois
    $chart = [];
    for ($i = 11; $i >= 0; $i--) {
        $m     = date('Y-m', strtotime("-$i months"));
        $label = ucfirst(strftime('%b', strtotime("-$i months")));
        // fallback si strftime non dispo
        $mNames = ['01'=>'Jan','02'=>'Fév','03'=>'Mar','04'=>'Avr','05'=>'Mai','06'=>'Jun',
                   '07'=>'Jul','08'=>'Aoû','09'=>'Sep','10'=>'Oct','11'=>'Nov','12'=>'Déc'];
        $label = $mNames[substr($m,5,2)] ?? $label;
        $chart[] = [
            'mois'       => $label,
            'naissances' => $cnt("SELECT COUNT(*) FROM naissances WHERE DATE_FORMAT(date_naissance,'%Y-%m')=?",[$m]),
            'mariages'   => $cnt("SELECT COUNT(*) FROM mariages   WHERE DATE_FORMAT(date_ceremonie,'%Y-%m')=?",[$m]),
            'deces'       => $cnt("SELECT COUNT(*) FROM deces      WHERE DATE_FORMAT(date_deces,'%Y-%m')=?",[$m]),
        ];
    }
    $stats['chart_mensuel'] = $chart;

    // Activité récente
    $s = $db->query("SELECT a.action,a.entite,a.entite_id,a.cree_le,CONCAT(u.prenom,' ',u.nom) as agent
                     FROM activite_log a LEFT JOIN utilisateurs u ON u.id=a.user_id
                     ORDER BY a.cree_le DESC LIMIT 10");
    $stats['activite_recente'] = $s->fetchAll();

    // Alertes actives
    $alertes = [];
    if ($stats['permis_retard'] > 0)
        $alertes[] = ['type'=>'error', 'msg'=>$stats['permis_retard'].' permis — délai légal dépassé', 'detail'=>'Réponse réglementaire obligatoire (28j)'];
    if ($stats['actes_attente'] > 0)
        $alertes[] = ['type'=>'warning', 'msg'=>$stats['actes_attente'].' actes en attente de validation', 'detail'=>'Naissance et décès à valider'];
    if ($stats['courriers_non_traites'] > 0)
        $alertes[] = ['type'=>'warning', 'msg'=>$stats['courriers_non_traites'].' courriers non traités', 'detail'=>'Boîte de réception'];
    if (empty($alertes))
        $alertes[] = ['type'=>'success', 'msg'=>'Aucune alerte en cours', 'detail'=>'Tous les dossiers sont à jour ✓'];
    $stats['alertes'] = $alertes;

    ok($stats);
}

// ═══════════════════════════════════════════════════════════════
// NAISSANCES
// ═══════════════════════════════════════════════════════════════
function listNaissances(): void {
    $db = db();
    $p  = qstr();
    $statut = $p['statut'] ?? '';
    $q      = $p['q']      ?? '';
    $page   = max(1,(int)($p['page']??1));
    $limit  = (int)($p['limit']??15);
    $offset = ($page-1)*$limit;

    $where=[]; $params=[];
    if ($statut) { $where[]="n.statut=?"; $params[]=$statut; }
    if ($q)      { $where[]="(n.reference LIKE ? OR n.prenom_enfant LIKE ? OR n.nom_enfant LIKE ? OR n.nom_pere LIKE ? OR n.nom_mere LIKE ?)";
                   $params=array_merge($params,array_fill(0,5,"%$q%")); }

    $wSQL = $where ? "WHERE ".implode(" AND ",$where) : "";
    $s = $db->prepare("SELECT n.*,CONCAT(u.prenom,' ',u.nom) as agent_nom FROM naissances n LEFT JOIN utilisateurs u ON u.id=n.agent_id $wSQL ORDER BY n.cree_le DESC LIMIT $limit OFFSET $offset");
    $s->execute($params);
    $rows = $s->fetchAll();

    $cs = $db->prepare("SELECT COUNT(*) FROM naissances n $wSQL"); $cs->execute($params);
    $total = (int)$cs->fetchColumn();
    ok(['items'=>$rows,'total'=>$total,'pages'=>max(1,(int)ceil($total/$limit)),'page'=>$page]);
}
function getNaissance($id): void {
    $s=db()->prepare("SELECT n.*,CONCAT(u.prenom,' ',u.nom) as agent_nom FROM naissances n LEFT JOIN utilisateurs u ON u.id=n.agent_id WHERE n.id=?");
    $s->execute([$id]);$r=$s->fetch();if(!$r)err("Introuvable",404);ok($r);
}
function createNaissance(): void {
    $db=db();$d=body();
    if(empty($d['prenom_enfant'])||empty($d['nom_enfant'])||empty($d['date_naissance'])||empty($d['lieu_naissance']))err("Champs obligatoires manquants");
    $ref=nextRef($db,'N','naissances','reference');
    $s=$db->prepare("INSERT INTO naissances(reference,prenom_enfant,prenom2_enfant,nom_enfant,sexe,date_naissance,heure_naissance,lieu_naissance,arrondissement,nom_pere,nni_pere,profession_pere,nom_mere,nni_mere,profession_mere,nom_declarant,qualite_declarant,cni_declarant,tel_declarant,statut,agent_id) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,'en_attente',?)");
    $s->execute([$ref,$d['prenom_enfant'],$d['prenom2_enfant']??null,$d['nom_enfant'],$d['sexe']??'M',$d['date_naissance'],$d['heure_naissance']??null,$d['lieu_naissance'],$d['arrondissement']??null,$d['nom_pere']??null,$d['nni_pere']??null,$d['profession_pere']??null,$d['nom_mere']??null,$d['nni_mere']??null,$d['profession_mere']??null,$d['nom_declarant']??($d['nom_pere']??''),$d['qualite_declarant']??null,$d['cni_declarant']??null,$d['tel_declarant']??null,$d['agent_id']??null]);
    $id=(int)$db->lastInsertId();
    log_activite($db,$d['agent_id']??null,'CREATION','naissance',$id,"Ref $ref");
    ok(['id'=>$id,'reference'=>$ref],201);
}
function updateNaissance($id): void {
    $db=db();$d=body();
    $allowed=['statut','observations','prenom_enfant','nom_enfant','date_naissance','lieu_naissance','nom_pere','nom_mere','agent_id','heure_naissance'];
    $sets=[];$params=[];
    foreach($allowed as $f){if(array_key_exists($f,$d)){$sets[]="$f=?";$params[]=$d[$f];}}
    if(($d['statut']??'')==='valide'){$sets[]="date_validation=NOW()";}
    if(!$sets)err("Rien à mettre à jour");
    $params[]=$id;
    $db->prepare("UPDATE naissances SET ".implode(',',$sets)." WHERE id=?")->execute($params);
    log_activite($db,$d['agent_id']??null,'MODIFICATION','naissance',$id,$d['statut']??'update');
    ok(['updated'=>true]);
}

// ═══════════════════════════════════════════════════════════════
// MARIAGES
// ═══════════════════════════════════════════════════════════════
function listMariages(): void {
    $db=db();$p=qstr();$q=$p['q']??'';$page=max(1,(int)($p['page']??1));$limit=15;$offset=($page-1)*$limit;
    $where=[];$params=[];
    if($q){$where[]="(reference LIKE ? OR nom_epoux LIKE ? OR nom_epouse LIKE ?)";$params=array_fill(0,3,"%$q%");}
    $wSQL=$where?"WHERE ".implode(" AND ",$where):"";
    $s=$db->prepare("SELECT * FROM mariages $wSQL ORDER BY cree_le DESC LIMIT $limit OFFSET $offset");$s->execute($params);
    $cs=$db->prepare("SELECT COUNT(*) FROM mariages $wSQL");$cs->execute($params);
    ok(['items'=>$s->fetchAll(),'total'=>(int)$cs->fetchColumn(),'pages'=>1]);
}
function getMariage($id): void {
    $s=db()->prepare("SELECT * FROM mariages WHERE id=?");$s->execute([$id]);$r=$s->fetch();if(!$r)err("Introuvable",404);ok($r);
}
function createMariage(): void {
    $db=db();$d=body();
    if(empty($d['nom_epoux'])||empty($d['nom_epouse'])||empty($d['date_ceremonie']))err("Champs obligatoires manquants");
    $ref=nextRef($db,'M','mariages','reference');
    $s=$db->prepare("INSERT INTO mariages(reference,nom_epoux,nni_epoux,ddn_epoux,profession_epoux,nom_epouse,nni_epouse,ddn_epouse,profession_epouse,date_ceremonie,regime_matrimonial,officiant,temoin1,temoin2,statut,agent_id) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,?,'en_attente',?)");
    $s->execute([$ref,$d['nom_epoux'],$d['nni_epoux']??null,$d['ddn_epoux']??null,$d['profession_epoux']??null,$d['nom_epouse'],$d['nni_epouse']??null,$d['ddn_epouse']??null,$d['profession_epouse']??null,$d['date_ceremonie'],$d['regime_matrimonial']??null,$d['officiant']??null,$d['temoin1']??null,$d['temoin2']??null,$d['agent_id']??null]);
    $id=(int)$db->lastInsertId();log_activite($db,$d['agent_id']??null,'CREATION','mariage',$id,"Ref $ref");
    ok(['id'=>$id,'reference'=>$ref],201);
}
function updateMariage($id): void {
    $db=db();$d=body();$allowed=['statut','officiant','date_ceremonie','regime_matrimonial','observations','agent_id','temoin1','temoin2'];
    $sets=[];$params=[];foreach($allowed as $f){if(array_key_exists($f,$d)){$sets[]="$f=?";$params[]=$d[$f];}}
    if(!$sets)err("Rien à mettre à jour");$params[]=$id;
    $db->prepare("UPDATE mariages SET ".implode(',',$sets)." WHERE id=?")->execute($params);ok(['updated'=>true]);
}

// ═══════════════════════════════════════════════════════════════
// DÉCÈS
// ═══════════════════════════════════════════════════════════════
function listDeces(): void {
    $db=db();$p=qstr();$q=$p['q']??'';$page=max(1,(int)($p['page']??1));$limit=15;$offset=($page-1)*$limit;
    $where=[];$params=[];
    if($q){$where[]="(reference LIKE ? OR nom_defunt LIKE ?)";$params=["%$q%","%$q%"];}
    $wSQL=$where?"WHERE ".implode(" AND ",$where):"";
    $s=$db->prepare("SELECT * FROM deces $wSQL ORDER BY cree_le DESC LIMIT $limit OFFSET $offset");$s->execute($params);
    $cs=$db->prepare("SELECT COUNT(*) FROM deces $wSQL");$cs->execute($params);
    ok(['items'=>$s->fetchAll(),'total'=>(int)$cs->fetchColumn(),'pages'=>1]);
}
function getDeces($id): void {
    $s=db()->prepare("SELECT * FROM deces WHERE id=?");$s->execute([$id]);$r=$s->fetch();if(!$r)err("Introuvable",404);ok($r);
}
function createDeces(): void {
    $db=db();$d=body();
    if(empty($d['nom_defunt'])||empty($d['date_deces'])||empty($d['lieu_deces']))err("Champs obligatoires manquants");
    $ref=nextRef($db,'D','deces','reference');
    $s=$db->prepare("INSERT INTO deces(reference,nom_defunt,ddn_defunt,age_defunt,sexe_defunt,date_deces,heure_deces,lieu_deces,cause_deces,nom_declarant,lien_declarant,tel_declarant,statut,agent_id) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,'en_attente',?)");
    $s->execute([$ref,$d['nom_defunt'],$d['ddn_defunt']??null,$d['age_defunt']??null,$d['sexe_defunt']??null,$d['date_deces'],$d['heure_deces']??null,$d['lieu_deces'],$d['cause_deces']??null,$d['nom_declarant']??'',$d['lien_declarant']??null,$d['tel_declarant']??null,$d['agent_id']??null]);
    $id=(int)$db->lastInsertId();log_activite($db,$d['agent_id']??null,'CREATION','deces',$id,"Ref $ref");
    ok(['id'=>$id,'reference'=>$ref],201);
}
function updateDeces($id): void {
    $db=db();$d=body();$allowed=['statut','observations','agent_id'];
    $sets=[];$params=[];foreach($allowed as $f){if(array_key_exists($f,$d)){$sets[]="$f=?";$params[]=$d[$f];}}
    if(($d['statut']??'')==='valide'){$sets[]="date_validation=NOW()";}
    if(!$sets)err("Rien à mettre à jour");$params[]=$id;
    $db->prepare("UPDATE deces SET ".implode(',',$sets)." WHERE id=?")->execute($params);
    log_activite($db,$d['agent_id']??null,'VALIDATION','deces',$id,$d['statut']??'');
    ok(['updated'=>true]);
}

// ═══════════════════════════════════════════════════════════════
// PERMIS DE CONSTRUIRE
// ═══════════════════════════════════════════════════════════════
function listPermis(): void {
    $db=db();$p=qstr();$statut=$p['statut']??'';$q=$p['q']??'';$page=max(1,(int)($p['page']??1));$limit=15;$offset=($page-1)*$limit;
    $where=[];$params=[];
    if($statut){$where[]="p.statut=?";$params[]=$statut;}
    if($q){$where[]="(p.reference LIKE ? OR p.nom_demandeur LIKE ? OR p.adresse_terrain LIKE ?)";$params=array_merge($params,array_fill(0,3,"%$q%"));}
    $wSQL=$where?"WHERE ".implode(" AND ",$where):"";
    $s=$db->prepare("SELECT p.*,CONCAT(u.prenom,' ',u.nom) as agent_nom,DATEDIFF(p.date_limite,CURDATE()) as jours_restants FROM permis_construire p LEFT JOIN utilisateurs u ON u.id=p.agent_id $wSQL ORDER BY p.date_limite ASC LIMIT $limit OFFSET $offset");
    $s->execute($params);
    $cs=$db->prepare("SELECT COUNT(*) FROM permis_construire p $wSQL");$cs->execute($params);
    ok(['items'=>$s->fetchAll(),'total'=>(int)$cs->fetchColumn(),'pages'=>1]);
}
function getPermis($id): void {
    $s=db()->prepare("SELECT p.*,DATEDIFF(p.date_limite,CURDATE()) as jours_restants FROM permis_construire p WHERE p.id=?");$s->execute([$id]);$r=$s->fetch();if(!$r)err("Introuvable",404);ok($r);
}
function createPermis(): void {
    $db=db();$d=body();
    if(empty($d['nom_demandeur'])||empty($d['type_travaux'])||empty($d['adresse_terrain']))err("Champs obligatoires manquants");
    $ref=nextRef($db,'PC','permis_construire','reference');
    $depot=date('Y-m-d');$limite=date('Y-m-d',strtotime('+28 days'));
    $s=$db->prepare("INSERT INTO permis_construire(reference,nom_demandeur,nni_demandeur,tel_demandeur,email_demandeur,type_travaux,surface_m2,adresse_terrain,arrondissement,num_titre_foncier,description_travaux,date_depot,date_limite,statut,agent_id) VALUES(?,?,?,?,?,?,?,?,?,?,?,?,?,'recu',?)");
    $s->execute([$ref,$d['nom_demandeur'],$d['nni_demandeur']??null,$d['tel_demandeur']??null,$d['email_demandeur']??null,$d['type_travaux'],$d['surface_m2']??null,$d['adresse_terrain'],$d['arrondissement']??null,$d['num_titre_foncier']??null,$d['description_travaux']??null,$depot,$limite,$d['agent_id']??null]);
    $id=(int)$db->lastInsertId();log_activite($db,$d['agent_id']??null,'CREATION','permis',$id,"Ref $ref");
    ok(['id'=>$id,'reference'=>$ref],201);
}
function updatePermis($id): void {
    $db=db();$d=body();$allowed=['statut','motif_refus','observations','agent_id'];
    $sets=[];$params=[];foreach($allowed as $f){if(array_key_exists($f,$d)){$sets[]="$f=?";$params[]=$d[$f];}}
    if(in_array($d['statut']??'',['accorde','refuse'])){$sets[]="date_decision=CURDATE()";}
    if(!$sets)err("Rien à mettre à jour");$params[]=$id;
    $db->prepare("UPDATE permis_construire SET ".implode(',',$sets)." WHERE id=?")->execute($params);
    log_activite($db,$d['agent_id']??null,'DECISION','permis',$id,$d['statut']??'');
    ok(['updated'=>true]);
}

// ═══════════════════════════════════════════════════════════════
// PARCELLES, INFRASTR, COURRIER
// ═══════════════════════════════════════════════════════════════
function listParcelles(): void {
    $db=db();$p=qstr();$q=$p['q']??'';$page=max(1,(int)($p['page']??1));$limit=15;$offset=($page-1)*$limit;
    $where=[];$params=[];
    if($q){$where[]="(proprietaire LIKE ? OR numero_titre LIKE ? OR quartier LIKE ?)";$params=array_fill(0,3,"%$q%");}
    $wSQL=$where?"WHERE ".implode(" AND ",$where):"";
    $s=$db->prepare("SELECT * FROM parcelles $wSQL ORDER BY cree_le DESC LIMIT $limit OFFSET $offset");$s->execute($params);
    $cs=$db->prepare("SELECT COUNT(*) FROM parcelles $wSQL");$cs->execute($params);
    ok(['items'=>$s->fetchAll(),'total'=>(int)$cs->fetchColumn(),'pages'=>1]);
}
function createParcelle(): void {
    $db=db();$d=body();if(empty($d['numero_titre'])||empty($d['proprietaire']))err("Champs obligatoires");
    $s=$db->prepare("INSERT INTO parcelles(numero_titre,proprietaire,nni_proprietaire,quartier,arrondissement,superficie_m2,usage_sol,statut) VALUES(?,?,?,?,?,?,?,?)");
    $s->execute([$d['numero_titre'],$d['proprietaire'],$d['nni_proprietaire']??null,$d['quartier']??null,$d['arrondissement']??null,$d['superficie_m2']??null,$d['usage_sol']??'residentiel',$d['statut']??'en_cours']);
    ok(['id'=>(int)$db->lastInsertId()],201);
}
function updateParcelle($id): void {
    $db=db();$d=body();$allowed=['proprietaire','statut','observations'];$sets=[];$params=[];
    foreach($allowed as $f){if(array_key_exists($f,$d)){$sets[]="$f=?";$params[]=$d[$f];}}
    if(!$sets)err("Rien");$params[]=$id;
    $db->prepare("UPDATE parcelles SET ".implode(',',$sets)." WHERE id=?")->execute($params);ok(['updated'=>true]);
}
function listInfrastr(): void {
    $s=db()->query("SELECT * FROM infrastructures ORDER BY statut='en_cours' DESC, date_fin_prevue ASC");
    ok($s->fetchAll());
}
function listCourriers(): void {
    $db=db();$p=qstr();$q=$p['q']??'';$page=max(1,(int)($p['page']??1));$limit=20;$offset=($page-1)*$limit;
    $where=[];$params=[];
    if($q){$where[]="(c.objet LIKE ? OR c.expediteur LIKE ? OR c.reference LIKE ?)";$params=array_fill(0,3,"%$q%");}
    $wSQL=$where?"WHERE ".implode(" AND ",$where):"";
    $s=$db->prepare("SELECT c.*,CONCAT(u.prenom,' ',u.nom) as agent_nom FROM courriers c LEFT JOIN utilisateurs u ON u.id=c.assigne_a $wSQL ORDER BY FIELD(c.priorite,'tres_urgent','urgent','normal'),c.cree_le DESC LIMIT $limit OFFSET $offset");
    $s->execute($params);
    $cs=$db->prepare("SELECT COUNT(*) FROM courriers c $wSQL");$cs->execute($params);
    ok(['items'=>$s->fetchAll(),'total'=>(int)$cs->fetchColumn()]);
}
function createCourrier(): void {
    $db=db();$d=body();if(empty($d['objet'])||empty($d['expediteur']))err("Champs obligatoires");
    $ref=nextRef($db,'C','courriers','reference');
    $s=$db->prepare("INSERT INTO courriers(reference,objet,expediteur,type_courrier,priorite,statut,assigne_a,contenu) VALUES(?,?,?,?,?,?,?,?)");
    $s->execute([$ref,$d['objet'],$d['expediteur'],$d['type_courrier']??'entrant',$d['priorite']??'normal','non_traite',$d['assigne_a']??null,$d['contenu']??null]);
    ok(['id'=>(int)$db->lastInsertId(),'reference'=>$ref],201);
}
function updateCourrier($id): void {
    $db=db();$d=body();$allowed=['statut','assigne_a'];$sets=[];$params=[];
    foreach($allowed as $f){if(array_key_exists($f,$d)){$sets[]="$f=?";$params[]=$d[$f];}}
    if(!$sets)err("Rien");$params[]=$id;
    $db->prepare("UPDATE courriers SET ".implode(',',$sets)." WHERE id=?")->execute($params);ok(['updated'=>true]);
}

// ═══════════════════════════════════════════════════════════════
// ACTIVITÉ & RECHERCHE
// ═══════════════════════════════════════════════════════════════
function listActivite(): void {
    $s=db()->query("SELECT a.*,CONCAT(u.prenom,' ',u.nom) as agent FROM activite_log a LEFT JOIN utilisateurs u ON u.id=a.user_id ORDER BY a.cree_le DESC LIMIT 30");
    ok($s->fetchAll());
}
function recherche(): void {
    $q=$_GET['q']??'';if(strlen(trim($q))<2){ok([]);return;}
    $db=db();$results=[];
    $tables=[['naissances','N','CONCAT(prenom_enfant,\" \",nom_enfant)','reference LIKE ? OR CONCAT(prenom_enfant,\" \",nom_enfant) LIKE ?'],
             ['mariages','M','CONCAT(nom_epoux,\" & \",nom_epouse)','reference LIKE ? OR nom_epoux LIKE ?'],
             ['deces','D','nom_defunt','reference LIKE ? OR nom_defunt LIKE ?'],
             ['permis_construire','PC','nom_demandeur','reference LIKE ? OR nom_demandeur LIKE ?']];
    foreach($tables as [$tbl,$pfx,$label,$whr]){
        $s=$db->prepare("SELECT id,'$pfx' as type_,$label as label,statut FROM $tbl WHERE $whr LIMIT 4");
        $s->execute(["%$q%","%$q%"]);$results=array_merge($results,$s->fetchAll());
    }
    ok($results);
}

function deleteRow(string $table, int $id): void {
    db()->prepare("DELETE FROM $table WHERE id=?")->execute([$id]);
    ok(['deleted'=>true]);
}