<div class="modal" id="cart-modal" style="margin-top: 50px;">
    <div class="modal-dialog">
      <div class="modal-content">
        <!-- Modal Header -->
        <div class="modal-header">
            <h2 class="modal-title">{{ request()->routeIs('home') ? __('homepage.card.add_to_cart', [], 'bn') : 'Add To Cart' }}</h2>
            <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
  
        <div class="modal-body">
            <div class="row">
                <div class="col-md-6">
                    <div id="cart-img"></div>
                </div>
                <div class="col-md-6">
                    <div class="row ml-1" >
                        <div class="col-12 pl-0 mb-2" id="nhide">
                            <p><strong>{{ request()->routeIs('home') ? __('homepage.card.regular_price', [], 'bn') : 'Regular Price:' }}</strong><span id="item_price"></span>{{ setting('CURRENCY_CODE_MIN') ?? 'TK' }}</p>
                        </div>
                        <div class="col-12 pl-0 mb-2" >
                            <p><strong id="nprice">{{ request()->routeIs('home') ? __('homepage.card.discount_price', [], 'bn') : 'Discount Price:' }}</strong><span id="del_price"></span>{{ setting('CURRENCY_CODE_MIN') ?? 'TK' }}</p>
                        </div>
                    </div>
                    <div class="row ml-1">
                        <div class="col-12 pl-0 mb-2">
                            <p><strong>{{ request()->routeIs('home') ? __('homepage.card.select_color', [], 'bn') : 'Select Color:' }}</strong></p>
                        </div>
                        
                        <div class="btn-group btn-group-toggle btn-color-group d-block mt-n2 ml-n2" data-toggle="buttons" id="colors">
                            
                        </div>
                    </div>
                    <div class="row ml-1 mb-2" id="attributes_all">
                        
                    </div>
                    <td class="invert">
                        <div class="quantity">
                            <div class="quantity-select">
                                <div class="entry value-minus">&nbsp;</div>
                                <input type="text" class="entry value" value="1">
                                <div class="entry value-plus active">&nbsp;</div>
                            </div>
                        </div>
                    </td>
                </div>
            </div>
            
        </div>
  
        <!-- Modal footer -->
        <div class="modal-footer">
            <button type="button" class="btn btn-danger" data-dismiss="modal">{{ request()->routeIs('home') ? __('homepage.card.close', [], 'bn') : 'Close' }}</button>
            <form action="{{route('add.cart')}}" method="post" id="addToCart">
                @csrf
                <fieldset>
                    <input required type="hidden" name="id" id="id">
                    <input required type="hidden" name="qty" id="qty" value="1">
                    <input required type="hidden" value="blank" name="color" id="color">
                    <div id="attr_values"></div>
                    <button type="submit" class="btn btn-success">{{ request()->routeIs('home') ? __('homepage.card.submit', [], 'bn') : 'Submit' }}</button>
                </fieldset>
            </form>
        </div>
  
      </div>
    </div>
</div>