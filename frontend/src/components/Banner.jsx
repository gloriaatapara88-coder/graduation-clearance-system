import React from 'react'

export default function Banner(){
  return (
    <header style={{display:'flex',justifyContent:'center',padding:'1rem 0',background:'linear-gradient(135deg,#1e40af 0%,#3b82f6 100%)'}}>
      <div style={{maxWidth:1100, width:'100%', display:'flex', alignItems:'center', justifyContent:'center', gap:16}}>
        <img src="https://fiesta-hover-19395808.figma.site/_components/v2/638d47e0b7b5cee8b3aa386c21f4adaaa043f2a8/Banner-1.ca66c92f.png" alt="Banner" style={{height:56,borderRadius:6,boxShadow:'0 2px 6px rgba(0,0,0,.1)'}}/>
      </div>
    </header>
  )
}
