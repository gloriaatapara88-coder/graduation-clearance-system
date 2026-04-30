import React, {useEffect, useState} from 'react'
import { getJson } from '../api/fetchClient'

export default function StudentDashboard(){
  const [student,setStudent] = useState(null)
  const [report,setReport] = useState(null)

  useEffect(()=>{
    const s = localStorage.getItem('student')
    if (s) setStudent(JSON.parse(s))
  },[])

  useEffect(()=>{
    async function load(){
      if (!student) return
      // backend should provide JSON report for student by email or id
      const r = await getJson(`get_application_details_api.php?email=${encodeURIComponent(student.email)}`)
      setReport(r)
    }
    load()
  },[student])

  function printReport(){ window.print() }

  if (!student) return <div className="container" style={{padding:24}}>Please login to view dashboard.</div>

  return (
    <div className="container" style={{padding:24}}>
      <div className="card" style={{padding:24}}>
        <h2>My Clearance Report</h2>
        <div style={{marginTop:12}}>
          <p><strong>Name:</strong> {student.name}</p>
          <p><strong>Reg No:</strong> {student.regno}</p>
          <p><strong>Course:</strong> {student.course}</p>
        </div>
        <h3 style={{marginTop:16}}>Department Status</h3>
        {!report && <p>Loading...</p>}
        {report && report.departments && (
          <table style={{width:'100%',borderCollapse:'collapse'}}>
            <thead>
              <tr><th style={{textAlign:'left',padding:8}}>Department</th><th style={{padding:8}}>Status</th><th style={{padding:8}}>Comment</th></tr>
            </thead>
            <tbody>
              {report.departments.map(d=> (
                <tr key={d.name}><td style={{padding:8}}>{d.name}</td><td style={{padding:8}}>{d.status}</td><td style={{padding:8}}>{d.comment|| '-'} </td></tr>
              ))}
            </tbody>
          </table>
        )}
        <div style={{marginTop:12}}>
          <button className="btn btn-primary" onClick={printReport}>Print Report</button>
        </div>
      </div>
    </div>
  )
}
