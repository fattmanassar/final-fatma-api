import { createRouter, createWebHistory } from "vue-router";
import Quiz from "@/views/Quiz.vue";

const routes = [
  {
    path: "/",
    // هنا App.vue نفسه يتحكم بالواجهة والـ Tabs
    component: () => import("@/App.vue"),
  },
  {
    path: "/student/quiz",
    component: Quiz,
    meta: { requiresAuth: true, ability: "student" },
  },
 
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem("token");
  const ability = localStorage.getItem("ability");

  if (to.meta.requiresAuth) {
    if (!token) return next("/"); // نرجع للصفحة الرئيسية بدل صفحة login
    if (to.meta.ability && to.meta.ability !== ability) return next("/");
  }

  next();
});

export default router;
