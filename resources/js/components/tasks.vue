<style>
  /* ==================== Tasks ============================= */
 .tasks {
  display: none;
  position: absolute;
  top: 1em;
  right: 1em;
  width: auto;
  padding: 5px;
  font-family: 'Ubuntu', sans-serif;
  font-size: 10px;
  font-weight: 400;
  color: rgb(0, 0, 0);
  background: rgba(255, 255, 255, 0.95);
  backdrop-filter: blur(10px);
  border-radius: 12px;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.2);
  min-width: 140px;
  max-width: 200px;
  z-index: -1;
}

.daily {
  background: linear-gradient(135deg, rgb(147, 89, 251) 0%, rgb(77, 10, 183) 100%);
  color: white;
  padding: 8px 12px;
  border-radius: 8px;
  margin-bottom: 8px;
  text-align: center;
  font-weight: 500;
  font-size: 11px;
  letter-spacing: 0.5px;
  box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
}

.task {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 6px 10px;
  margin: 4px 0;
  background: rgba(248, 250, 252, 0.8);
  border: 1px solid rgba(226, 232, 240, 0.6);
  border-radius: 6px;
  font-size: 10px;
  font-weight: 500;
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  position: relative;
  overflow: hidden;
}

.task::before {
  content: '';
  position: absolute;
  left: 0;
  top: 0;
  height: 100%;
  width: 3px;
  background: linear-gradient(180deg, #e2e8f0 0%, #cbd5e1 100%);
  transition: all 0.3s ease;
}

.task span:first-child {
  color: #64748b;
  font-weight: 600;
  font-size: 9px;
  letter-spacing: 0.3px;
}

.task span:last-child {
  color: #475569;
  font-size: 9px;
}

.task.valid {
  background: linear-gradient(135deg, rgba(34, 197, 94, 0.1) 0%, rgba(22, 163, 74, 0.05) 100%);
  border-color: rgba(34, 197, 94, 0.3);
  color: #166534;
}

.task.valid::before {
  background: linear-gradient(180deg, #22c55e 0%, #16a34a 100%);
  box-shadow: 0 0 8px rgba(34, 197, 94, 0.4);
}

.task.valid span:first-child {
  color: #166534;
}

.task.valid span:last-child {
  color: #22c55e;
}

.task.valid .fas.fa-check {
  color: #16a34a;
  text-shadow: 0 0 4px rgba(34, 197, 94, 0.3);
  animation: checkPulse 2s ease-in-out infinite;
}

@keyframes checkPulse {
  0%, 100% {
    opacity: 1;
    transform: scale(1);
  }
  50% {
    opacity: 0.8;
    transform: scale(1.1);
  }
}

/* Responsive adjustments */
@media (max-width: 480px) {
  .tasks {
    top: 0.5em;
    right: 0.5em;
    font-size: 9px;
    min-width: 120px;
  }
  
  .daily {
    padding: 6px 8px;
    font-size: 10px;
  }
  
  .task {
    padding: 5px 8px;
    font-size: 9px;
  }
  
  .task span:first-child,
  .task span:last-child {
    font-size: 8px;
  }
}
</style>

<template>
<div class="tasks">
    <div class="daily">
        <span>Daily&nbsp;Tasks&nbsp;({{this.count}}/3)&nbsp;</span>
    </div>
    <div>
        <div class="task" :class="{valid:this.task >9}">
            <span>T&nbsp;1</span>
            <span v-if="this.task < 10">{{this.task}}&nbsp;s</span>
            <span v-else><i class="fas fa-check"></i></span>
        </div>
        <div class="task" v-if="this.task > 9" :class="{valid:this.task >99}">
            <span>T&nbsp;2</span>
            <span v-if="this.task < 100">{{this.task}}&nbsp;s</span>
            <span v-else><i class="fas fa-check"></i></span>
        </div>
        <div class="task" v-if="this.task > 99" :class="{valid:this.task > 999}">
            <span>T&nbsp;3</span>
            <span v-if="this.task < 1000">{{this.task}}&nbsp;s</span>
            <span v-else><i class="fas fa-check"></i></span>
        </div>
    </div>
</div>

</template>


<script>
import { useCookies } from "vue3-cookies";
export default {
    setup() {
        const { cookies } = useCookies();
        return { cookies };
    },
    data() {
            return{
                task: 0,
                count: 1
            }
        },
    mounted() {
    if(this.cookies.get("task")){
        this.task = this.cookies.get("task");
        this.tasks();
    }

    },
    methods: {
            tasks(){
                this.task++;
                if(this.task>9)
                this.count=2;
                if(this.task>999)
                this.count=3;
                this.cookies.set("task", this.task,"8h");
            }
        }

}



</script>