const url=(import.meta.env.VITE_SUPABASE_URL||'').replace(/\/+$/,'');
const anonKey=import.meta.env.VITE_SUPABASE_ANON_KEY||'';

export function isSupabaseConfigured(){return Boolean(url&&anonKey)}
async function read(path){
 if(!isSupabaseConfigured())return [];
 const response=await fetch(url+path,{headers:{apikey:anonKey,Authorization:`Bearer ${anonKey}`}});
 if(!response.ok)throw new Error(`Supabase mengembalikan HTTP ${response.status}.`);
 return response.json();
}
export async function getMembers(){return read('/rest/v1/members?select=*')}
export async function getActivities(){return read('/rest/v1/weekly_activities?select=*&order=week_number.asc,id.asc')}
