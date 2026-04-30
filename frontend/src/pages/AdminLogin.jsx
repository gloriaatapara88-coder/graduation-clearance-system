import React, {useState} from 'react'
import { useNavigate } from 'react-router-dom'
import { postJson } from '../api/fetchClient'

export default function AdminLogin(){
  const nav = useNavigate()
  const [email,setEmail] = useState('')
  const [password,setPassword] = useState('')
  const [error,setError] = useState('')

  async function submit(e){
    e.preventDefault()
    try{
      const res = await postJson('admin_login_api.php',{email,password})
      if (res.success){
        localStorage.setItem('admin', JSON.stringify(res.admin))
        nav('/admin/dashboard')
      } else setError(res.message || 'Invalid credentials')
    }catch(e){ setError('Network error') }
  }

  return (
    <div className="container" style={{display:'flex',justifyContent:'center',padding:24}}>
      <form className="card" style={{maxWidth:420,width:'100%',padding:24}} onSubmit={submit}>
        <h2>Admin Login</h2>
        {error && <div style={{color:'crimson'}}>{error}</div>}
        <label>Email</label>
        <input type="email" required value={email} onChange={e=>setEmail(e.target.value)} />
        <label>Password</label>
        <input type="password" required value={password} onChange={e=>setPassword(e.target.value)} />
        <div style={{marginTop:12,display:'flex',justifyContent:'flex-end'}}>
          <button className="btn btn-primary" type="submit">Login</button>
        </div>
      </form>
    </div>
  )
}
