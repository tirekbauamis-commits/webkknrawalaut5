const url=(import.meta.env.VITE_SUPABASE_URL||'').replace(/\/+$/,'');
const anonKey=import.meta.env.VITE_SUPABASE_ANON_KEY||'';
const sessionKey='kkn-rawa-laut-supabase-session';
let session=null;
try{session=JSON.parse(localStorage.getItem(sessionKey)||'null')}catch{}

export function isSupabaseConfigured(){return Boolean(url&&anonKey)}
function requireConfig(){if(!isSupabaseConfigured())throw new Error('Backend belum dikonfigurasi. Tambahkan URL dan anon key Supabase ke GitHub Actions Secrets.')}
function saveSession(value){session=value;try{if(value)localStorage.setItem(sessionKey,JSON.stringify(value));else localStorage.removeItem(sessionKey)}catch{}}
async function token(){
 if(!session?.access_token)return anonKey;
 if(Number(session.expires_at||0)>Math.floor(Date.now()/1000)+45)return session.access_token;
 if(!session.refresh_token){saveSession(null);return anonKey}
 const response=await fetch(`${url}/auth/v1/token?grant_type=refresh_token`,{method:'POST',headers:{apikey:anonKey,'Content-Type':'application/json'},body:JSON.stringify({refresh_token:session.refresh_token})});
 const data=await response.json().catch(()=>({}));
 if(!response.ok){saveSession(null);throw new Error(data.msg||data.message||'Sesi admin habis. Silakan masuk lagi.')}
 saveSession({...data,expires_at:Math.floor(Date.now()/1000)+Number(data.expires_in||3600)});
 return session.access_token;
}
async function request(path,{method='GET',body,headers={},auth=false}={}){
 requireConfig();
 const bearer=auth?await token():anonKey;
 const isForm=typeof FormData!=='undefined'&&body instanceof FormData;
 const isBlob=typeof Blob!=='undefined'&&body instanceof Blob;
 const bodyHeaders=isForm?{}:isBlob?{'Content-Type':body.type||'application/octet-stream'}:{'Content-Type':'application/json'};
 const requestBody=body===undefined?undefined:isForm||isBlob?body:JSON.stringify(body);
 const response=await fetch(`${url}${path}`,{method,headers:{apikey:anonKey,Authorization:`Bearer ${bearer}`,...bodyHeaders,...headers},...(requestBody===undefined?{}:{body:requestBody})});
 const data=await response.json().catch(()=>null);
 if(!response.ok)throw new Error(data?.msg||data?.message||data?.error_description||data?.error||`Supabase mengembalikan HTTP ${response.status}.`);
 return data;
}

export async function loginAdmin(email,password){
 const data=await request('/auth/v1/token?grant_type=password',{method:'POST',body:{email,password}});
 saveSession({...data,expires_at:Math.floor(Date.now()/1000)+Number(data.expires_in||3600)});
 return data;
}
export async function logoutAdmin(){
 try{if(session?.access_token)await request('/auth/v1/logout',{method:'POST',auth:true})}finally{saveSession(null)}
}
export async function getMembers(){return request('/rest/v1/members?select=*')}
export async function updateMember(id,patch){
 const fields={};
 if('position'in patch)fields.photo_position=patch.position;
 if('zoom'in patch)fields.photo_zoom=patch.zoom;
 if('instagram'in patch)fields.instagram=patch.instagram;
 if('playlist'in patch)fields.favorite_playlist_url=patch.playlist;
 if('birth'in patch)fields.birth_info=patch.birth;
 if('bio'in patch)fields.bio=patch.bio;
 if('role'in patch)fields.role=patch.role;
 if('name'in patch)fields.name=patch.name;
 if('prodi'in patch)fields.prodi=patch.prodi;
 if('photo'in patch)fields.photo=patch.photo;
 await request(`/rest/v1/members?id=eq.${encodeURIComponent(id)}`,{method:'PATCH',body:fields,headers:{Prefer:'return=minimal'},auth:true});
}
export async function uploadImage(file,path){
 const cleanPath=path.split('/').map(encodeURIComponent).join('/');
 await request(`/storage/v1/object/site-media/${cleanPath}`,{method:'POST',body:file,headers:{'Content-Type':file.type||'image/jpeg','x-upsert':'true'},auth:true});
 return `${url}/storage/v1/object/public/site-media/${cleanPath}`;
}
export async function getActivities(){return request('/rest/v1/weekly_activities?select=*&order=week_number.asc,id.asc')}
export async function saveActivity(item,file){
 let photoPath=item.photo_path||'';
 if(file){const suffix=(file.name?.split('.').pop()||'jpg').toLowerCase().replace(/[^a-z0-9]/g,'')||'jpg';photoPath=await uploadImage(file,`activities/${crypto.randomUUID()}.${suffix}`)}
 const record={week_number:Number(item.week_number),title:item.title,description:item.description,activity_date:item.activity_date||null,photo_path:photoPath,video_url:item.video_url||'',notes:item.notes||''};
 if(item.id){await request(`/rest/v1/weekly_activities?id=eq.${encodeURIComponent(item.id)}`,{method:'PATCH',body:record,headers:{Prefer:'return=minimal'},auth:true});return item.id}
 const created=await request('/rest/v1/weekly_activities?select=id',{method:'POST',body:record,headers:{Prefer:'return=representation'},auth:true});
 return created?.[0]?.id;
}
