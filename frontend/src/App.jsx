import React from 'react'
import { Routes, Route } from 'react-router-dom'
import Welcome from './pages/Welcome'
import StudentChoice from './pages/StudentChoice'
import StudentApply from './pages/StudentApply'
import StudentApplySuccess from './pages/StudentApplySuccess'
import StudentLogin from './pages/StudentLogin'
import StudentDashboard from './pages/StudentDashboard'
import AdminLogin from './pages/AdminLogin'
import AdminDashboard from './pages/AdminDashboard'
import AdminStudents from './pages/AdminStudents'
import Banner from './components/Banner'

export default function App(){
  return (
    <div>
      <Banner />
      <Routes>
        <Route path="/" element={<Welcome/>} />
        <Route path="/student" element={<StudentChoice/>} />
        <Route path="/student/apply" element={<StudentApply/>} />
        <Route path="/student/apply-success" element={<StudentApplySuccess/>} />
        <Route path="/student/login" element={<StudentLogin/>} />
        <Route path="/student/dashboard" element={<StudentDashboard/>} />
        <Route path="/admin/login" element={<AdminLogin/>} />
        <Route path="/admin/dashboard" element={<AdminDashboard/>} />
        <Route path="/admin/students" element={<AdminStudents/>} />
      </Routes>
    </div>
  )
}
