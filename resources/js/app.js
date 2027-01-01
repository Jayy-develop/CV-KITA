import Alpine from 'alpinejs';
import resumeEditor from './resume-editor';

window.Alpine = Alpine;
Alpine.data('resumeEditor', resumeEditor);
Alpine.start();
