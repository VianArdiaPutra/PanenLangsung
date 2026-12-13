

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

import { initWilayah } from './wilayah';
document.addEventListener('DOMContentLoaded', initWilayah);

import './pesan-form';
