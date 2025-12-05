<template>
  <div class="dashboard-container">
    <h2 class="title">📦 Live Order Updates</h2>

    <!-- Notification Box -->
    <transition name="fade">
      <div v-if="latestOrder" class="toast">
        <strong>🛒 New Order Received!</strong>
        <p>Order #{{ latestOrder.id }} — ${{ latestOrder.total_price }}</p>
      </div>
    </transition>

    <!-- Order List -->
    <div class="order-list">
      <h3 class="sub-title">Recent Orders</h3>

      <p v-if="orders.length === 0" class="empty">Waiting for new orders...</p>

      <ul v-else>
        <li v-for="order in orders" :key="order.id" class="order-card">
          <div>
            <h4>Order #{{ order.id }}</h4>
            <p><strong>Total:</strong> ${{ order.total_price }}</p>
            <p><strong>Customer:</strong> {{ order.customer?.first_name }} {{ order.customer?.last_name }}</p>
          </div>
        </li>
      </ul>
    </div>
  </div>
</template>

<script>
export default {
  data() {
    return {
      orders: [],
      latestOrder: null,
      sound: null,
    };
  },

  mounted() {
    console.log("OrderNotification component mounted!");

    // Load notification sound
    this.sound = new Audio("https://assets.mixkit.co/active_storage/sfx/2513/2513-preview.mp3");

    // Listen to Broadcasted Events
    window.Echo.channel("orders_" + this.$store.state.shopId)
      .listen(".OrderCreated_" , (event) => {
        console.log("New Order:", event);
      });

  },

  methods: {
    playSound() {
      if (this.sound) this.sound.play();
    }
  }
};
</script>

<style scoped>
.dashboard-container {
  padding: 20px;
  width: 90%;
  margin: auto;
  font-family: Arial, sans-serif;
}

.title {
  font-size: 26px;
  font-weight: bold;
  margin-bottom: 20px;
}

.sub-title {
  font-size: 20px;
  margin-bottom: 10px;
}

.empty {
  font-size: 16px;
  color: #888;
}

.order-list ul {
  list-style: none;
  padding: 0;
}

.order-card {
  padding: 15px;
  margin-bottom: 10px;
  border-radius: 6px;
  background: #f1f5ff;
  border-left: 5px solid #4a61ff;
}

.toast {
  background: #fff3cd;
  padding: 15px;
  border-left: 5px solid #ffcc00;
  margin-bottom: 20px;
  animation: slideIn 0.4s ease-out;
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.5s;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

@keyframes slideIn {
  from { transform: translateX(-20px); opacity: 0; }
  to   { transform: translateX(0); opacity: 1; }
}
</style>
