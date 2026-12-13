import { boot } from '../extend';
import '../extend/common';
import React from 'react';
import { createRoot } from 'react-dom/client';
import '../admin.css';
import Root from '../components/Root';
import Templates from './Templates';

boot(() => createRoot(document.getElementById('shopglut-root')).render(<Root><Templates /></Root>));
