import React from 'react';
import {link} from "react-router-dom";
import ReactDOM from 'react-dom';       
import { BrowserRouter as Router, Route, Routes } from 'react-router-dom';
import Home from './home';
import Example from './Example';      
export default function Routers() {
    return (
        <Router>           
            <Routes>
                <Route path="/" element={<Home />} />
                <Route path="/example" element={<Example />} />
            </Routes>
        </Router>
    )
}   
if (document.getElementById('routers')) {
    ReactDOM.render(<Routers />, document.getElementById('routers'));
}