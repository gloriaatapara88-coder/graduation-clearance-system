import React from 'react'
import { useNavigate } from 'react-router-dom'

export default function Welcome(){
  const nav = useNavigate()
  return (
    <main className="container">
      <div className="hero card" style={{textAlign:'center',padding:'3rem',marginTop:24}}>
        <h1 style={{fontSize:36,margin:0}}>Welcome to Graduation Clearance</h1>
        <p style={{color:'#6b7280'}}>Select your account type to continue</p>
        <div style={{display:'flex',gap:16,justifyContent:'center',marginTop:24}}>
          <button className="btn btn-primary" onClick={()=>nav('/student')}>Student Portal →</button>
          <button className="btn btn-ghost" onClick={()=>nav('/admin/login')}>Admin Portal →</button>
        </div>
      </div>
    </main>
  )
}
