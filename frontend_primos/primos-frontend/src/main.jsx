import { StrictMode } from 'react'
import { createRoot } from 'react-dom/client'
import './index.css'
import App from './App.jsx'
import Primos from './primos.jsx'
createRoot(document.getElementById('root')).render(
  <StrictMode>
    <Primos />
  </StrictMode>,
)
