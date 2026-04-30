import React, {useEffect, useState} from 'react'
import { getJson, postJson } from '../api/fetchClient'

export default function AdminDashboard(){
  const [applications,setApplications] = useState([])
  const [loading,setLoading] = useState(true)

  useEffect(()=>{
    async function load(){
      setLoading(true)
        const res = await getJson('applications_api.php')
      setApplications(res.applications || [])
      setLoading(false)
    }
    load()
  },[])

  async function updateStatus(appId, status, comment, department = null){
    const payload = {application_id: appId, status, comment}
    if (department) payload.department = department
    await postJson('update_status_api.php', payload)
    // reload
    const res = await getJson('applications_api.php')
    setApplications(res.applications || [])
  }

  if (loading) return <div className="container" style={{padding:24}}>Loading...</div>

  return (
    <div className="container" style={{padding:24}}>
      <h2>Applications</h2>
      <div className="card" style={{padding:12,overflowX:'auto'}}>
        <table style={{width:'100%'}}>
          <thead>
            <tr><th>Name</th><th>RegNo</th><th>Course</th><th>Faculty</th><th>Status</th><th>Comment</th><th>Action</th></tr>
          </thead>
          <tbody>
            {applications.map(a=> (
              <tr key={a.application_id}>
                <td>{a.name}</td>
                <td>{a.regno}</td>
                <td>{a.course}</td>
                <td>{a.faculty}</td>
                <td>{a.status}</td>
                <td>{a.comment || '-'}</td>
                <td>
                  <button className="btn btn-primary" onClick={()=>updateStatus(a.application_id,'cleared','')}>Mark Cleared</button>
                  <button className="btn btn-ghost" onClick={async ()=>{
                    const dept = prompt('Department name to update (e.g. Library)')
                    if (!dept) return
                    const status = prompt("Status for this department (cleared / not cleared / pending)", 'not cleared')
                    if (!status) return
                    const comment = prompt('Optional comment for this department', '') || ''
                    await updateStatus(a.application_id, status, comment, dept)
                  }}>Manage Dept</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  )
}
