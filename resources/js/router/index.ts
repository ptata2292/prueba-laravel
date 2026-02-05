import { createRouter, createWebHistory } from 'vue-router'
import QuoteList from '../views/QuoteList.vue'
import QuoteDetail from '../views/QuoteDetail.vue'

const router = createRouter({
    history: createWebHistory('/quotes-ui'),
    routes: [
        {
            path: '/',
            name: 'home',
            component: QuoteList
        },
        {
            path: '/:id',
            name: 'detail',
            component: QuoteDetail,
            props: true
        }
    ]
})

export default router
