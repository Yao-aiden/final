import assert from 'node:assert/strict';
import {createHmac,createHash} from 'node:crypto';
import worker from './index.mjs';
const env = {RELAY_KEY:'test-only'};
const origin = 'http://lrgs.ftsm.ukm.my';
const mac = s => createHmac('sha256',env.RELAY_KEY).update(s).digest('hex');
function call(path, input, site=origin) {
  const body = JSON.stringify(input);
  return worker.fetch(new Request('https://example.org/'+path, {
    method:'POST', headers:{Origin:site,'Content-Type':'application/json','Content-Length':String(body.length)}, body
  }),env);
}
const good = {success:true,hostname:'lrgs.ftsm.ukm.my',action:'uiflow_login',cdata:'f'.repeat(48)};
let result = good;
globalThis.fetch = async () => Response.json(result);
assert.equal((await call('login',{token:'sample'},'https://example.org')).status,403);
for (const patch of [{success:false},{action:'other'},{hostname:'other'},{cdata:''},{metadata:{result_with_testing_key:true}}]) {
  result = {...good,...patch};
  assert.equal((await call('login',{token:'sample'})).status,403);
}
result = good;
const login = await call('login',{token:'sample'});
assert.equal((await login.json()).proof, mac('login:'+good.cdata+':'+createHash('sha256').update('sample').digest('hex')));
const hash = 'a'.repeat(64);
const body = JSON.stringify({hash,time:Math.floor(Date.now()/1000),data:{monthly:[],products:[]}});
const tag = mac('sales:'+body);
assert.equal((await call('sales',{body:body+' ',tag})).status,403);
const old = JSON.stringify({hash,time:1});
assert.equal((await call('sales',{body:old,tag:mac('sales:'+old)})).status,403);
const insights = {monthly:'one month',products:'sales'};
result = {candidates:[{finishReason:'STOP',content:{parts:[{text:JSON.stringify(insights)}]}}]};
const signed = await (await call('sales',{body,tag})).json();
assert.deepEqual(JSON.parse(signed.body),insights);
assert.equal(signed.tag,mac('insights:'+hash+':'+signed.body));
console.log('Worker validation tests passed');
