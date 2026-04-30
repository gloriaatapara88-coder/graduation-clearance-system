import React, {useState, useEffect} from 'react'
import { useNavigate } from 'react-router-dom'
import { postJson } from '../api/fetchClient'

export default function StudentApply(){
  const nav = useNavigate()
  const [form,setForm] = useState({name:'',regno:'',year:'',faculty:'',course:'',study_mode:'',campus:'Main Campus',email:'',password:''})
  const [loading,setLoading] = useState(false)
  const [error,setError] = useState('')
  const [searchResults,setSearchResults] = useState([])
  const [query,setQuery] = useState('')

  useEffect(()=>{
    // prefill from query params (admin action)
    const params = new URLSearchParams(window.location.search)
    const regno = params.get('regno')
    const name = params.get('name')
    if (regno) setForm(f=>({...f,regno}))
    if (name) setForm(f=>({...f,name}))
  },[])

  useEffect(()=>{
    let id;
    if (query && query.length>1) {
      id = setTimeout(async ()=>{
        try{
          const res = await fetch(`/backend/get_students_api.php?q=${encodeURIComponent(query)}&limit=10`)
          const json = await res.json()
          setSearchResults(json.students || [])
        }catch(e){ setSearchResults([]) }
      },250)
    } else setSearchResults([])
    return ()=> clearTimeout(id)
  },[query])

  async function submit(e){
    e.preventDefault()
    setError('')
    setLoading(true)
    try{
      console.log('Submitting apply form', form)
      const res = await postJson('apply_clearance_api.php', form)
      console.log('Apply response', res)
      if (res.success) {
        nav('/student/apply-success')
      } else {
        setError(res.message || 'Unable to apply')
      }
    }catch(err){ setError('Network error') }
    setLoading(false)
  }

  return (
    <div className="container" style={{display:'flex',justifyContent:'center',padding:24}}>
      <form className="card" style={{maxWidth:720,width:'100%',padding:24}} onSubmit={submit}>
        <h2>Apply for Graduation Clearance</h2>
        {error && <div style={{color:'crimson'}}>{error}</div>}
        <div style={{display:'grid',gridTemplateColumns:'1fr 1fr',gap:12}}>
          <div>
            <label>Name</label>
            <input required value={form.name} onChange={e=>setForm({...form,name:e.target.value})} />
          </div>
          <div>
            <label>Reg No</label>
            <input required value={form.regno} onChange={e=>setForm({...form,regno:e.target.value})} />
          </div>
          <div>
            <label>Year</label>
            <input value={form.year} onChange={e=>setForm({...form,year:e.target.value})} />
          </div>
          <div>
            <label>Faculty</label>
            <select value={form.faculty} onChange={e=>setForm({...form,faculty:e.target.value})}>
              <option value="">-- Select faculty --</option>
              {['Science','Business','Education','Arts'].map(f=> (
                <option key={f} value={f}>{f}</option>
              ))}
            </select>
          </div>
          <div>
            <label>Course</label>
            <select value={form.course} onChange={e=>setForm({...form,course:e.target.value})}>
              <option value="">-- Select course --</option>
              {['DIT','Computer Science','Business Administration','Law','Nursing','Engineering'].map(c=> (
                <option key={c} value={c}>{c}</option>
              ))}
            </select>
          </div>
          <div>
            <label>Study Mode</label>
            <select value={form.study_mode} onChange={e=>setForm({...form,study_mode:e.target.value})}>
              <option value="">-- Select study mode --</option>
              {['Full Time','Part Time','Distance'].map(s=> (
                <option key={s} value={s}>{s}</option>
              ))}
            </select>
          </div>
          <div>
            <label>Campus</label>
            <select value={form.campus} onChange={e=>setForm({...form,campus:e.target.value})}>
              <option value="">-- Select campus --</option>
              {['Main Campus','Rubaga Campus','Nakawa Campus'].map(ca=> (
                <option key={ca} value={ca}>{ca}</option>
              ))}
            </select>
          </div>
          <div>
            <label>Email</label>
            <input type="email" required value={form.email} onChange={e=>setForm({...form,email:e.target.value})} />
          </div>
          <div>
            <label>Password</label>
            <input type="password" required value={form.password} onChange={e=>setForm({...form,password:e.target.value})} />
          </div>
        </div>
        <div style={{marginTop:12}}>
          <label>Search existing students (name / regno)</label>
          <input placeholder="Type name or regno to search" value={query} onChange={e=>setQuery(e.target.value)} />
          {searchResults.length>0 && (
            <div style={{border:'1px solid #eee',padding:8,marginTop:8,maxHeight:200,overflowY:'auto'}}>
              {searchResults.map(s=> (
                <div key={s.student_id} style={{padding:6,borderBottom:'1px solid #f3f3f3'}}>
                  <strong>{s.name}</strong> — {s.regno} — {s.course}
                  <div style={{marginTop:6}}>
                    <button className="btn" onClick={()=>{
                      setForm(f=>({
                        ...f,
                        name: s.name,
                        regno: s.regno,
                        course: s.course,
                        faculty: s.faculty,
                        study_mode: s.study_mode,
                        campus: s.campus,
                        email: s.email
                      }));
                      setSearchResults([]);
                      setQuery('');
                    }}>Use this student</button>
                  </div>
                </div>
              ))}
            </div>
          )}
        </div>
        <div style={{marginTop:16,display:'flex',justifyContent:'flex-end'}}>
          <button className="btn btn-primary" type="submit" disabled={loading}>{loading? 'Applying...' : 'Apply'}</button>
        </div>
      </form>
    </div>
  )
}
