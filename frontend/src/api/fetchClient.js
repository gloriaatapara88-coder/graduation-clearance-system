const API_BASE = (import.meta.env.VITE_API_BASE) || `http://${window.location.hostname}/gr/${encodeURIComponent('Graduation Clearance System')}/backend`;

export async function postJson(url, data){
  try{
    const res = await fetch(`${API_BASE}/${url}`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
    const text = await res.text();
    try {
      const json = JSON.parse(text || '{}');
      if (!res.ok) return { success: false, message: json.message || `HTTP ${res.status}` };
      return json;
    } catch (e) {
      console.error('Non-JSON response:', text);
      return { success: false, message: 'Non-JSON response from server' };
    }
  }catch(err){
    console.error('postJson error',err);
    return { success:false, message:err.message }
  }
}

export async function getJson(url){
  try{
    const res = await fetch(`${API_BASE}/${url}`);
    const text = await res.text();
    try { return JSON.parse(text || '{}'); } catch(e){ console.error('Non-JSON response:', text); return { success:false, message:'Non-JSON response from server' } }
  }catch(err){console.error('getJson error',err); return { success:false, message:err.message } }
}

export const __client_ok = true;
