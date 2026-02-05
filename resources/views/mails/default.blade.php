@if ($action == 1)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has approved your deposit.</p>
    <strong>Deposit ID: {{ $deposit->transaction_id }}</strong>
@endif
@if ($action == 2)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has declined your deposit.</p>
    <strong>Deposit ID: {{ $deposit->transaction_id }}</strong>
@endif
@if ($action == 3)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has activated your account.</p>
@endif
@if ($action == 4)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has deactivated your account.</p>
@endif
@if ($action == 5)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has changed your truck type.</p>
@endif
@if ($action == 6)
    <p>Your truck has been added successfully.</p>
@endif
@if ($action == 7)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has started an order.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 8)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has completed an order.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 9)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has reassigned you in an order.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 10)
    <p>You have a new order request.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 11)
    <p>Your wallet balance is below the minimum required amount.</p>
@endif
@if ($action == 12)
    <p>Your order request has been accepted.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 13)
    <p>Your order has been cancelled.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 14)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has added an order for you.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 15)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has revised the order fare for Order ID: {{ $order->id }}.</p>
    <p>Previous Fare: {{ $order->fare }} Birr</p>
    <p>Revised Fare: {{ $order->revised_fare }} Birr</p>
@endif
@if ($action == 16)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has changed the pickup location of your order.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 17)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has changed the drop location of your order.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 18)
    <p>Your order is on the way.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 19)
    <p>Your order is marked completed by driver. Please share the OTP with the driver. Your OTP is: <strong>{{ $order->otp }}</strong></p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 20)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has added deposit. Please confirm.</p>
    <strong>Deposit ID: {{ $deposit->transaction_id }}</strong>
@endif
@if ($action == 21)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has placed an order.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 22)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has accepted the revise fare.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 23)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has accepted the trip.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 24)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has sarted the trip.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 25)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has completed the trip.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 26)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has declined the order.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
@if ($action == 27)
    <p>{{ $actor->name }} ({{ $actor->roles->name }}) has declined the order.</p>
    <strong>Order ID: {{ $order->id }}</strong>
@endif
