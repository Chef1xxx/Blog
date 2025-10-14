// window.$ = window.jQuery = require( 'jquery' )
// import { tns } from 'tiny-slider/src/tiny-slider'
// window.tns = tns
import Splide from '@splidejs/splide'
window.Splide = Splide

import 'bootstrap'

import 'magnific-popup'
import 'jquery-lazy'

import './utils/cookies.js' // Функции для работы с куками
import './utils/lazy.js' // Функционал для ленивой загрузки карт и картинок

import './extend' // Скрипты расширяющие функционал библиотек
import './components'
import './core' // Основной функционал, который использутеся везде
import './woocommerce' // Скрипты для работы с интернет-магазином
import './pages' // Скрипты свойственные только для конкретных страниц
