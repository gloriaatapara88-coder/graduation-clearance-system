import React from 'react'
import { useNavigate } from 'react-router-dom'

export default function StudentApplySuccess(){
  const nav = useNavigate()
  return (
    <div className="container" style={{display:'flex',justifyContent:'center',padding:24}}>
      <div className="card" style={{maxWidth:640,width:'100%',padding:24,textAlign:'center'}}>
        <h2>Application Submitted</h2>
        <p>Your clearance application has been received. You can login later with your email and password to track progress.</p>
        <div style={{marginTop:12}}>
          <button className="btn btn-primary" onClick={()=>nav('/student/login')}>Proceed to Login</button>
        </div>
      </div>
    </div>
  )
}
