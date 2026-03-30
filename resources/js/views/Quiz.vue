<template>
    <div class="quiz-container">
        <!-- ======= خطوة 1: اختيار المسار ======= -->
        <div v-if="step === 1" class="step-box">
            <h2>اختر المسار الذي ترغب بتقييم ميولك له:</h2>
            <select v-model="selectedCareerPath">
                <option :value="null" disabled>-- اختر مسار --</option>
                <option
                    v-for="path in careerPaths"
                    :key="path.id"
                    :value="path"
                >
                    {{ path.name }} - {{ path.description }}
                </option>
            </select>
            <button
                class="btn-next"
                :disabled="!selectedCareerPath"
                @click="startQuiz"
            >
                ابدأ الاختبار
            </button>
        </div>

        <!-- ======= خطوة 2: عرض الأسئلة ======= -->
        <div v-if="step === 2" class="step-box">
            <h2>اختبار تحديد ميولك: {{ selectedCareerPath.name }}</h2>

            <div v-if="loading">جاري تحميل الأسئلة...</div>

            <div v-else>
                <div
                    v-for="q in paginatedQuestions"
                    :key="q.id"
                    class="question-box"
                >
                    <h3>{{ q.question_text }}</h3>

                    <div v-for="c in q.choices" :key="c.id" class="choice">
                        <label>
                            <input
                                type="radio"
                                :name="'q' + q.id"
                                :value="c.id"
                                v-model="answers[q.id]"
                            />
                            {{ c.text }}
                        </label>
                    </div>
                </div>

                <!-- أزرار التنقل -->
                <div class="nav-buttons">
                    <button @click="prevPage" :disabled="page === 1">
                        السابق
                    </button>
                    <button v-if="page < totalPages" @click="nextPage">
                        التالي
                    </button>
                    <button v-else @click="finishQuiz" class="btn-finish">
                        إنهاء الاختبار
                    </button>
                </div>
            </div>
        </div>

        <!-- ======= خطوة 3: النتيجة ======= -->
        <div v-if="step === 3 && result" class="step-box result-box">
            <h2>النتيجة:</h2>
            <p>
                المسار الذي اخترته:
                <strong>{{ result.career_path_name }}</strong>
            </p>
            <p>
                نسبة التوافق:
                <strong
                    >{{ result.compatibility_percentage.toFixed(2) }}%</strong
                >
            </p>
        </div>
    </div>
</template>

<script>
import axios from "axios";

export default {
    data() {
        return {
            step: 1,
            careerPaths: [],
            selectedCareerPath: null,
            questions: [],
            answers: {},
            page: 1,
            perPage: 3,
            loading: false,
            result: null,
        };
    },

    computed: {
        totalPages() {
            return Math.ceil(this.questions.length / this.perPage);
        },
        paginatedQuestions() {
            const start = (this.page - 1) * this.perPage;
            return this.questions.slice(start, start + this.perPage);
        },
    },

    async mounted() {
        await this.fetchCareerPaths();
    },

    methods: {
        async fetchCareerPaths() {
            try {
                const token = localStorage.getItem("token");
                const res = await axios.get("/api/student/career-paths", {
                    headers: { Authorization: `Bearer ${token}` },
                });
                this.careerPaths = res.data.career_paths || [];
            } catch (err) {
                console.error("CareerPaths ERROR:", err.response || err);
            }
        },

        async startQuiz() {
            if (!this.selectedCareerPath) return;

            this.loading = true;

            try {
                const token = localStorage.getItem("token");

                // 1️⃣ حذف الإجابات القديمة (بدء محاولة جديدة)
                await axios.post(
                    "/api/student/start-quiz",
                    {},
                    { headers: { Authorization: `Bearer ${token}` } },
                );

                // 2️⃣ جلب الأسئلة الخاصة بالمسار
                const res = await axios.get("/api/student/questions", {
                    params: { career_path_id: this.selectedCareerPath.id },
                    headers: { Authorization: `Bearer ${token}` },
                });

                this.questions = res.data;

                // 3️⃣ الانتقال لمرحلة الاختبار
                this.step = 2;
            } catch (err) {
                console.error("Start Quiz ERROR:", err.response || err);
            } finally {
                this.loading = false;
            }
        },
        nextPage() {
            this.page++;
            window.scrollTo(0, 0);
        },

        prevPage() {
            this.page--;
            window.scrollTo(0, 0);
        },

        async finishQuiz() {
            const token = localStorage.getItem("token");

            try {
                for (const qId of Object.keys(this.answers)) {
                    const payload = {
                        question_id: parseInt(qId),
                        choice_id: parseInt(this.answers[qId]),
                    };

                    await axios.post("/api/student/answer", payload, {
                        headers: { Authorization: `Bearer ${token}` },
                    });

                    console.log("Saved answer:", payload);
                }

                // بعد حفظ كل الإجابات، حساب النتيجة
                const resultRes = await axios.post(
                    "/api/student/calculate-answers",
                    { career_path_id: this.selectedCareerPath.id }, // <-- هنا أضفنا الحقل المطلوب
                    { headers: { Authorization: `Bearer ${token}` } },
                );

                console.log("Quiz Result:", resultRes.data);
                this.result = resultRes.data;
                this.step = 3;
            } catch (err) {
                console.error("Submit ERROR:", err.response?.data || err);
            }
        },
    },
};
</script>

<style scoped>
.quiz-container {
    max-width: 750px;
    margin: auto;
    padding: 20px;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

.step-box {
    background: #f7f9fc;
    border-radius: 12px;
    padding: 20px;
    margin-bottom: 25px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
}

h2 {
    color: #2c3e50;
    margin-bottom: 15px;
}

.question-box {
    background: #ffffff;
    padding: 15px;
    margin-bottom: 18px;
    border-radius: 10px;
    border-left: 4px solid #3498db;
}

.choice {
    margin: 8px 0;
}

select {
    padding: 8px 12px;
    border-radius: 6px;
    border: 1px solid #ccc;
    width: 100%;
    margin-bottom: 15px;
}

.nav-buttons {
    display: flex;
    justify-content: space-between;
    margin-top: 20px;
}

button {
    padding: 10px 18px;
    border: none;
    border-radius: 6px;
    color: white;
    cursor: pointer;
    font-weight: bold;
    background-color: #3498db;
}

.btn-next {
    background-color: #3498db;
}

.btn-finish {
    background-color: #27ae60;
}

button:disabled {
    background: #ccc;
    cursor: not-allowed;
}

.result-box {
    background: #e0f7fa;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
    font-size: 1.1rem;
}
</style>
