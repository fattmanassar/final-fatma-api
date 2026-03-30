<template>
    <div>
        <!-- ================= BEFORE LOGIN ================= -->
        <div v-if="!isLoggedIn" class="container mt-5" style="max-width: 500px">
            <h3 class="text-center mb-4">Career Path System</h3>

            <div class="card shadow-sm">
                <div class="card-body">
                    <!-- Tabs -->
                    <ul class="nav nav-pills justify-content-center mb-4">
                        <li class="nav-item">
                            <button
                                class="nav-link"
                                :class="{ active: activeTab === 'student' }"
                                @click="activeTab = 'student'"
                            >
                                Student Login
                            </button>
                        </li>

                        <li class="nav-item">
                            <button
                                class="nav-link"
                                :class="{ active: activeTab === 'register' }"
                                @click="activeTab = 'register'"
                            >
                                Register
                            </button>
                        </li>
                    </ul>

                    <!-- ================= STUDENT LOGIN ================= -->
                    <form
                        v-if="activeTab === 'student'"
                        @submit.prevent="studentLogin"
                    >
                        <h5 class="text-center mb-3">Student Login</h5>

                        <input
                            type="email"
                            v-model="student.email"
                            class="form-control mb-3"
                            placeholder="Email"
                            required
                        />

                        <input
                            type="password"
                            v-model="student.password"
                            class="form-control mb-3"
                            placeholder="Password"
                            required
                        />

                        <button class="btn btn-primary w-100">Login</button>
                    </form>

                    <!-- ================= REGISTER ================= -->
                    <!-- ================= REGISTER ================= -->
                    <form
                        v-if="activeTab === 'register'"
                        @submit.prevent="register"
                    >
                        <h5 class="text-center mb-3">Create Student Account</h5>

                        <!-- الاسم الكامل -->
                        <div class="mb-3">
                            <input
                                type="text"
                                v-model="registerForm.name"
                                class="form-control"
                                placeholder="Full Name"
                                required
                            />
                        </div>

                        <!-- البريد الالكتروني -->
                        <div class="mb-3">
                            <input
                                type="email"
                                v-model="registerForm.email"
                                class="form-control"
                                placeholder="Email"
                                required
                            />
                        </div>

                        <!-- كلمة المرور -->
                        <div class="mb-3">
                            <input
                                type="password"
                                v-model="registerForm.password"
                                class="form-control"
                                placeholder="Password"
                                required
                            />
                        </div>

                        <!-- تأكيد كلمة المرور -->
                        <div class="mb-3">
                            <input
                                type="password"
                                v-model="registerForm.password_confirmation"
                                class="form-control"
                                placeholder="Confirm Password"
                                required
                            />
                        </div>

                        <!-- Grade -->
                        <div class="mb-3">
                            <input
                                type="text"
                                v-model="registerForm.grade"
                                class="form-control"
                                placeholder="Grade (e.g., 10, 12-A)"
                                required
                            />
                        </div>

                        <!-- Type -->
                        <div class="mb-3">
                            <select
                                v-model="registerForm.type"
                                class="form-select"
                                required
                            >
                                <option value="" disabled>Select Type</option>
                                <option value="Scientific">Scientific</option>
                                <option value="literary">Literary</option>
                                <option value="religious">Religious</option>
                                <option value="industrial">Industrial</option>
                            </select>
                        </div>

                        <!-- زر إنشاء الحساب -->
                        <div class="d-grid mt-3">
                            <button type="submit" class="btn btn-primary w-100">
                                Create Account
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- ================= AFTER LOGIN ================= -->
        <div v-else>
            <!-- Top Bar -->
            <div
                class="d-flex justify-content-between align-items-center text-bg-light px-3 py-2"
            >
                <span>Welcome to Career Path System</span>

                <div>
                    <button
                        class="btn btn-sm btn-outline-primary"
                        @click="logout"
                    >
                        Logout
                    </button>
                </div>
            </div>

            <div class="container mt-4">
                <router-view />
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";
import api from "@/services/api";

const router = useRouter();

const isLoggedIn = ref(false);
const userType = ref(null);
const activeTab = ref("student");

// forms
const student = ref({ email: "", password: "" });
const registerForm = ref({
    name: "",
    email: "",
    password: "",
    password_confirmation: "", // يجب أن يكون بهذا الاسم
    grade: "",
    type: "",
});

onMounted(() => {
    const type = localStorage.getItem("userType");
    if (type) {
        isLoggedIn.value = true;
        userType.value = type;
    }
});

// ================= STUDENT LOGIN =================
const studentLogin = async () => {
    const res = await api.post("/student/login", student.value);

    localStorage.setItem("token", res.data.token);
    localStorage.setItem("userType", "student");
    localStorage.setItem("ability", "student");

    isLoggedIn.value = true;
    userType.value = "student";

    router.push("/student/quiz");
};

// ================= REGISTER =================
const register = async () => {
    try {
        console.log("Registering with data:", registerForm.value);
        const payload = {
            name: registerForm.value.name,
            email: registerForm.value.email,
            password: registerForm.value.password,
            password_confirmation: registerForm.value.password_confirmation,
            grade: registerForm.value.grade,
            type: registerForm.value.type,
        };

        await api.post("/sign_up", payload, {
            headers: { "Content-Type": "application/json" },
        });

        alert("Account created successfully 🎉");
        activeTab.value = "student";

        // إعادة تعيين الفورم
        registerForm.value = {
            name: "",
            email: "",
            password: "",
            password_confirmation: "",
            grade: "",
            type: "",
        };
    } catch (err) {
        console.error(err);
        alert(
            err.response?.data?.message ||
                "Registration failed. Check your input.",
        );
    }
};

// logout
const logout = () => {
    localStorage.clear();
    isLoggedIn.value = false;
    router.push("/");
};
</script>
