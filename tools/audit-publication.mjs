import {createHash} from 'node:crypto';
import {readFileSync,existsSync} from 'node:fs';
import {spawnSync} from 'node:child_process';
function git(args,binary=false) {
    const r=spawnSync('git',args,{encoding:binary?undefined:'utf8',maxBuffer:128*1024*1024});
    if(r.status!==0) throw Error('Échec de Git : '+args[0]);
    return r.stdout;
}
const mode=process.argv[2]??'--index';
if(!['--index','--history','--worktree'].includes(mode)) throw Error('Mode : --index, --history ou --worktree');
const localSecrets=[];
for(const file of ['.env','.env.testing','.env.backup','.env.production']) {
    if(!existsSync(file)) continue;
    for(const line of readFileSync(file,'utf8').split(/\r?\n/)) {
        const m=line.match(/^([A-Z0-9_]*(?:PASSWORD|SECRET|TOKEN|KEY))=(.*)$/);
        if(!m) continue;
        const value=m[2].trim().replace(/^(['"])(.*)\1$/,'$2');
        if(value.length>=6&&!['null','false','your_secret'].includes(value)) localSecrets.push(value);
    }
}
const forbidden=/^(?:\.env(?:$|\.(?!example$))|auth\.json$|vendor\/|node_modules\/|public\/(?:uploads\/|storage(?:\/|$))|storage\/app\/(?:migration|private|public)\/|tests\/original\/|docs\/legacy-database\/)|(?:^|\/)(?:[^/]+\.(?:log|bak|cookies|pem|key|sqlite3?)|[^/]+\.sql\.(?:gz|zip))$/i;
const findings=[];
const scanned=new Set();
let total=0;
function finding(path,kind,content,offset=0) {
    findings.push({path,kind,line:content.slice(0,offset).split('\n').length});
}
function inspect(path,buffer,id) {
    if(forbidden.test(path)) findings.push({path,kind:'chemin privé interdit',line:1});
    if(scanned.has(id)) return;
    scanned.add(id);total++;
    if(buffer.includes(0)) return;
    const content=buffer.toString('utf8');
    for(const secret of localSecrets) {
        const at=content.indexOf(secret);
        if(at>=0) finding(path,'valeur sensible du fichier local .env',content,at);
    }
    const patterns=[
        ['clé applicative',/base64:[A-Za-z0-9+/]{40,}={0,2}/g],
        ['jeton connu',/(?:gh[pousr]_[A-Za-z0-9]{30,}|github_pat_[A-Za-z0-9_]{35,}|AKIA[A-Z0-9]{16}|sk_live_[A-Za-z0-9]{16,})/g],
        ['clé privée',/-----BEGIN (?:RSA |EC |OPENSSH )?PRIVATE KEY-----/g],
        ['URL authentifiée',/https?:\/\/[^/\s:@]+:[^/\s@]{5,}@/g],
        ['hash de mot de passe littéral',/\$2[aby]\$\d{2}\$[./A-Za-z0-9]{53}/g],
    ];
    for(const [label,pattern] of patterns) for(const match of content.matchAll(pattern)) {
        // Hash factice de comparaison pour un utilisateur absent, vérifié distinct des hashes de comptes.
        const dummyFallback = label === 'hash de mot de passe littéral'
            && ['app/Services/AuthService.php','docs/FONCTIONS_PERSONNALISEES_LARAVEL.md'].includes(path)
            && createHash('sha256').update(match[0]).digest('hex') === '43b91532ec5bc7dff643be6c3141dca1c603087bdffca01a650fb035243719ca';
        if(!dummyFallback) finding(path,label,content,match.index);
    }
    const assignment=/(?:["']?(?:password|passwd|DB_PASSWORD|DB_MAINTENANCE_PASSWORD|SMTP_PASSWORD|APP_KEY|api[_-]?key|client[_-]?secret)["']?\s*(?:=>|=|:)\s*)(["'])([^"'\r\n]{6,})\1(?!\s*[.+])/gi;
    for(const match of content.matchAll(assignment)) {
        if(match[2].includes('$')||match[2].startsWith('env(')||match[2].includes('random_bytes(')) continue;
        finding(path,'mot de passe ou secret littéral à examiner',content,match.index);
    }
    if(path==='.env.example') {
        for(const match of content.matchAll(/^(?:APP_KEY|[A-Z0-9_]*(?:PASSWORD|SECRET|TOKEN))=(.+)$/gm)) {
            finding(path,'valeur sensible non vide dans le modèle',content,match.index);
        }
    }
    // Les coordonnées publiques des auteurs des dépendances ne sont pas des données FoodShare.
    if(path!=='composer.lock'&&path!=='tools/audit-publication.mjs') {
        for(const match of content.matchAll(/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/g)) {
            if(/@example\.(?:test|com|org|net)$/.test(match[0])||match[0]==='vous@exemple.fr') continue;
            finding(path,'adresse email concrète à examiner',content,match.index);
        }
    }
}
if(mode==='--history') {
    const commits=git(['rev-list','--all']).trim().split(/\s+/).filter(Boolean);
    if(!commits.length) throw Error('Aucun commit à auditer.');
    for(const commit of commits) {
        for(const entry of git(['ls-tree','-rz','--full-tree',commit]).split('\0').filter(Boolean)) {
            const m=entry.match(/^\d+ blob ([a-f0-9]+)\t([\s\S]+)$/);
            if(m) inspect(m[2],git(['cat-file','blob',m[1]],true),m[1]);
        }
    }
} else if(mode==='--worktree') {
    const files=git(['ls-files','-z','--cached','--others','--exclude-standard']).split('\0').filter(Boolean);
    for(const path of new Set(files)) inspect(path,readFileSync(path),path);
} else {
    for(const entry of git(['ls-files','--stage','-z']).split('\0').filter(Boolean)) {
        const m=entry.match(/^\d+ ([a-f0-9]+) 0\t([\s\S]+)$/);
        if(!m) throw Error('Index non fusionné.');
        inspect(m[2],git(['cat-file','blob',m[1]],true),m[1]);
    }
}
for(const row of findings) console.error(row.path+':'+row.line+' — '+row.kind+' [valeur masquée]');
console.log(JSON.stringify({mode,blobs_scanned:total,findings:findings.length}));
if(findings.length) process.exitCode=1;
