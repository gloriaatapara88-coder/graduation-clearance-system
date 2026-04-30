import React from 'react'
import { useNavigate } from 'react-router-dom'

export default function StudentChoice(){
  const nav = useNavigate()
  return (
    <div className="container" style={{display:'flex',justifyContent:'center',padding:24}}>
      <div className="card" style={{maxWidth:640,width:'100%',padding:24}}>
        <h2 style={{textAlign:'center'}}>Student Portal</h2>
        <div style={{display:'flex',gap:12,justifyContent:'center',marginTop:16}}>
          <button className="btn btn-primary" onClick={()=>nav('/student/apply')}>Apply for Clearance</button>
          <button className="btn btn-ghost" onClick={()=>nav('/student/login')}>Login</button>
        </div>
      </div>
    </div>
  )
}
