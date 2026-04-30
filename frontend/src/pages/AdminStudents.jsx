import React, {useEffect, useState} from 'react'
import { getJson } from '../api/fetchClient'
import { useNavigate } from 'react-router-dom'

export default function AdminStudents(){
  const [students,setStudents] = useState([])
  const [loading,setLoading] = useState(true)
  const nav = useNavigate()

  useEffect(()=>{
    async function load(){
      setLoading(true)
      try{
        const res = await fetch('/backend/get_students_api.php')
        const json = await res.json()
        setStudents(json.students || [])
      }catch(e){ setStudents([]) }
      setLoading(false)
    }
    load()
  },[])

  if (loading) return <div className="container" style={{padding:24}}>Loading students...</div>

  return (
    <div className="container" style={{padding:24}}>
      <h2>Students</h2>
      <div className="card" style={{padding:12,overflowX:'auto'}}>
        <table style={{width:'100%'}}>
          <thead>
            <tr><th>Name</th><th>RegNo</th><th>Course</th><th>Faculty</th><th>Study Mode</th><th>Campus</th><th>Email</th><th>Action</th></tr>
          </thead>
          <tbody>
            {students.map(s=> (
              <tr key={s.student_id}>
                <td>{s.name}</td>
                <td>{s.regno}</td>
                <td>{s.course}</td>
                <td>{s.faculty}</td>
                <td>{s.study_mode}</td>
                <td>{s.campus}</td>
                <td>{s.email}</td>
                <td>
                  <button className="btn" onClick={()=>nav(`/student/apply?regno=${encodeURIComponent(s.regno)}&name=${encodeURIComponent(s.name)}`)}>Open in Apply</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}
